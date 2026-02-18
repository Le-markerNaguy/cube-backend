<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Paiement;
use App\Models\Plat;
use App\Models\User;
use App\Models\LigneCommande;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /**
     * Last 30 days revenue
     */
    public function revenue30Days()
    {
        $revenue = Paiement::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(amount) as total')
            )
            ->where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'labels' => $revenue->pluck('date'),
            'data' => $revenue->pluck('total'),
            'total' => $revenue->sum('total'),
        ]);
    }

    /**
     * Global dashboard with multiple indicators
     */
    public function dashboard()
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $startWeek = Carbon::now()->startOfWeek();
        $startMonth = Carbon::now()->startOfMonth();

        // =========================
        // 📊 TODAY INDICATORS
        // =========================

        $todayOrders = Commande::whereDate('created_at', $today)->count();
        $yesterdayOrders = Commande::whereDate('created_at', $yesterday)->count();

        $todayRevenue = Paiement::where('payment_status', 'paid')
            ->whereDate('created_at', $today)
            ->sum('amount');

        $yesterdayRevenue = Paiement::where('payment_status', 'paid')
            ->whereDate('created_at', $yesterday)
            ->sum('amount');

        $menuDishes = Plat::where('type', 'menu')->count();

        $monthRegistrations = User::where('created_at', '>=', $startMonth)->count();

        // =========================
        // 📈 TRENDS
        // =========================

        $trends = [
            'orders' => $todayOrders - $yesterdayOrders,
            'revenue' => $todayRevenue - $yesterdayRevenue,
            'dishes' => 0, // optional (dishes evolution)
            'registrations' => User::whereDate('created_at', $today)->count()
        ];

        // =========================
        // 📆 WEEK REVENUE (by day)
        // =========================

        $weekRevenue = Paiement::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(amount) as total')
            )
            ->where('payment_status', 'paid')
            ->where('created_at', '>=', $startWeek)
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function ($row) {
                return [
                    'day' => Carbon::parse($row->date)->format('D'),
                    'amount' => (float) $row->total
                ];
            });

        // =========================
        // 🍽 POPULAR DISHES
        // =========================

        $totalOrders = LigneCommande::sum('quantity');

        $popularDishes = LigneCommande::select(
                'plat_id',
                DB::raw('SUM(quantity) as total')
            )
            ->with('plat')
            ->groupBy('plat_id')
            ->orderByDesc('total')
            ->take(5)
            ->get()
            ->map(function ($line) use ($totalOrders) {
                return [
                    'name' => $line->plat?->name ?? 'Unknown',
                    'orders' => (int) $line->total,
                    'percentage' => $totalOrders > 0
                        ? round(($line->total / $totalOrders) * 100, 2)
                        : 0
                ];
            });

        // =========================
        // 🧾 RECENT ORDERS
        // =========================

        $recentOrders = Commande::with(['user', 'lignes.plat'])
            ->latest()
            ->take(5)
            ->get();

        // =========================
        // ✅ FINAL RESPONSE
        // =========================

        return $this->apiResponse([
            'today_orders' => $todayOrders,
            'today_revenue' => (float) $todayRevenue,
            'menu_dishes' => $menuDishes,
            'month_registrations' => $monthRegistrations,
            'trends' => $trends,
            'week_revenue' => $weekRevenue,
            'popular_dishes' => $popularDishes,
            'recent_orders' => $recentOrders
        ]);
    }
}

