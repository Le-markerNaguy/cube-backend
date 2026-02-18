<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PlatPersonnalise;
use App\Models\PersoBase;
use App\Models\PersoAccompagnement;
use App\Models\PersoSupplement;
use App\Models\VariationPlat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlatPersonnaliseController extends Controller
{
    // Method to create a customized dish
    public function store(Request $request)
    {
        $request->validate([
            'base.plat_id' => 'required|exists:plats,id',
            'base.variation_id' => 'required|exists:variation_plats,id',
            'base.quantity' => 'required|integer|min:1',

            'accompaniments' => 'array',
            'supplements' => 'array',
        ]);

        DB::beginTransaction();

        try {
            $customizedDish = PlatPersonnalise::create([
                'user_id' => $request->user()->id,
                'total' => 0
            ]);

            // ====================
            // BASE (required)
            // ====================

            $baseVariation = VariationPlat::findOrFail($request->base['variation_id']);
            $baseCalculatedPrice = $baseVariation->price * $request->base['quantity'];

            PersoBase::create([
                'plat_personnalise_id' => $customizedDish->id,
                'base_id' => $request->base['plat_id'],
                'variation_id' => $baseVariation->id,
                'quantity' => $request->base['quantity'],
                'calculated_price' => $baseCalculatedPrice
            ]);

            $total = $baseCalculatedPrice;

            // ====================
            // ACCOMPANIMENTS
            // ====================

            if ($request->accompaniments) {
                foreach ($request->accompaniments as $item) {
                    $variation = VariationPlat::findOrFail($item['variation_id']);
                    $price = $variation->price * $item['quantity'];

                    PersoAccompagnement::create([
                        'plat_personnalise_id' => $customizedDish->id,
                        'accompagnement_id' => $item['plat_id'],
                        'variation_id' => $variation->id,
                        'quantity' => $item['quantity'],
                        'calculated_price' => $price
                    ]);

                    $total += $price;
                }
            }

            // ====================
            // SUPPLEMENTS
            // ====================

            if ($request->supplements) {
                foreach ($request->supplements as $item) {
                    $variation = VariationPlat::findOrFail($item['variation_id']);
                    $price = $variation->price * $item['quantity'];

                    PersoSupplement::create([
                        'plat_personnalise_id' => $customizedDish->id,
                        'supplement_id' => $item['plat_id'],
                        'variation_id' => $variation->id,
                        'quantity' => $item['quantity'],
                        'calculated_price' => $price
                    ]);

                    $total += $price;
                }
            }

            $customizedDish->update(['total' => $total]);

            DB::commit();

            return $this->apiResponse([
                'total' => $total
            ], 'Customized dish created');

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->apiResponse(null, $e->getMessage(), false, 500);
        }
    }
}

