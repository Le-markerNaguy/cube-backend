<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\LigneCommande;
use App\Models\Panier;
use App\Models\Paiement;
use App\Services\MobileMoneyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommandeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'delivery_address' => 'required|string',
            'payment_method' => 'required|in:airtel_money,mobile_cash,cash_on_delivery'
        ]);

        $user = $request->user();

        $panier = Panier::where('user_id', $user->id)
                        ->where('is_active', true)
                        ->with('lignes')
                        ->first();

        if (!$panier || $panier->lignes->isEmpty()) {
            return $this->apiResponse(null, 'Empty cart', false, 422);
        }

        DB::beginTransaction();

        try {
            // 1️⃣ Create order
            $commande = Commande::create([
                'user_id' => $user->id,
                'panier_id' => $panier->id,
                'total' => $panier->total,
                'delivery_address' => $request->delivery_address,
                'order_status' => 'pending',
                'order_date' => now()
            ]);

            // 2️⃣ Copy cart lines → order lines
            foreach ($panier->lignes as $ligne) {
                LigneCommande::create([
                    'commande_id' => $commande->id,
                    'plat_id' => $ligne->plat_id,
                    'customized_dish_id' => $ligne->customized_dish_id,
                    'quantity' => $ligne->quantity,
                    'unit_price' => $ligne->unit_price,
                    'subtotal' => $ligne->subtotal
                ]);
            }

            // 3️⃣ Create payment
            $paymentStatus = 'pending'; // Always pending initially

            if ($request->payment_method !== 'cash_on_delivery') {
                $service = new MobileMoneyService();
                $response = $service->initiatePayment(
                    $user->phone,
                    $panier->total,
                    $commande->id
                );

                if (!isset($response['status']) || $response['status'] !== 'success') {
                    throw new \Exception('Payment initialization error');
                }
            }

            Paiement::create([
                'commande_id' => $commande->id,
                'payment_method' => $request->payment_method,
                'amount' => $panier->total,
                'payment_status' => $paymentStatus
            ]);

            // 4️⃣ Deactivate cart
            $panier->update(['is_active' => false]);

            DB::commit();

            return $this->apiResponse([
                'commande_id' => $commande->id
            ], 'Order created successfully', true, 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->apiResponse(null, $e->getMessage(), false, 500);
        }
    }
}

