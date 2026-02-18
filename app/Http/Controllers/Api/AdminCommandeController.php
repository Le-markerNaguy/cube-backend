<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Events\CommandeStatutChange;
use App\Models\Commande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminCommandeController extends Controller
{
    // Method to list orders with possibility to filter by status
    public function index(Request $request)
    {
        $query = Commande::with(['user', 'paiement'])
                         ->orderBy('created_at', 'desc');

        if ($request->order_status) {
            $query->where('order_status', $request->order_status);
        }

        $paginated = $query->paginate(15);
        return $this->apiResponse($paginated->items(), '', true, 200, $paginated);
    }

    // Method to display order details
    public function show($id)
    {
        $commande = Commande::with([
            'lignes.plat',
            'lignes.platPersonnalise.base',
            'lignes.platPersonnalise.accompagnements',
            'lignes.platPersonnalise.supplements',
            'paiement',
            'user'
        ])->findOrFail($id);

        return $this->apiResponse($commande);
    }

    // Method to update order status
    public function updateStatut(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'required|in:preparing,delivering,delivered'
        ]);

        $commande = Commande::findOrFail($id);

        $oldStatus = $commande->order_status;
        $newStatus = $request->order_status;

        if ($oldStatus === 'pending') {
            // Only allow to preparing
            if ($newStatus !== 'preparing') {
                return $this->apiResponse(null, 'First step: preparing', false, 422);
            }
        }

        // 🔒 Workflow security
        if ($oldStatus === 'delivered') {
            return $this->apiResponse(null, 'Order already delivered', false, 422);
        }

        if ($oldStatus === 'preparing' && $newStatus === 'delivered') {
            return $this->apiResponse(null, 'Go through delivering first', false, 422);
        }

        DB::beginTransaction();

        try {
            $commande->order_status = $newStatus;

            if ($newStatus === 'delivering') {
                $commande->departure_delivery_date = now();
            }

            if ($newStatus === 'delivered') {
                $commande->delivered_date = now();
            }

            $commande->save();
            event(new CommandeStatutChange(
                $commande,
                $oldStatus,
                $newStatus
            ));

            DB::commit();

            return $this->apiResponse([
                'order_status' => $commande->order_status
            ], 'Status updated');

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->apiResponse(null, $e->getMessage(), false, 500);
        }
    }
}

