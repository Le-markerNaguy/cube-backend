<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Panier;
use App\Models\LignePanier;
use App\Models\Plat;
use App\Models\PlatPersonnalise;

class PanierController extends Controller
{
    private function getActivePanier($user)
    {
        return Panier::firstOrCreate(
            [
                'user_id' => $user->id,
                'is_active' => true
            ],
            [
                'total' => 0
            ]
        );
    }

    public function index(Request $request)
    {
        $panier = $this->getActivePanier($request->user());
        return $this->apiResponse($panier->load('lignes.plat'));
    }

    /**
     * Add a dish to the cart
     */
    public function addPlat(Request $request)
    {
        $request->validate([
            'plat_id' => 'required|exists:plats,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $plat = Plat::findOrFail($request->plat_id);

        if ($plat->type !== 'menu') {
            return $this->apiResponse(null, 'Invalid dish', false, 422);
        }

        $panier = $this->getActivePanier($request->user());

        $price = $plat->base_price;

        // 🔎 Check if dish already exists in cart
        $existingLine = LignePanier::where('panier_id', $panier->id)
            ->where('plat_id', $plat->id)
            ->first();

        if ($existingLine) {
            // ✅ Increase quantity
            $existingLine->quantity += $request->quantity;
            $existingLine->subtotal = $existingLine->quantity * $price;
            $existingLine->save();
        } else {
            // ✅ Create a new line
            LignePanier::create([
                'panier_id' => $panier->id,
                'plat_id' => $plat->id,
                'quantity' => $request->quantity,
                'unit_price' => $price,
                'subtotal' => $price * $request->quantity
            ]);
        }

        $this->recalculatePanier($panier);

        return $this->apiResponse(null, 'Cart updated');
    }

    // Method to recalculate cart total
    private function recalculatePanier($panier)
    {
        $total = $panier->lignes()->sum('subtotal');
        $panier->update(['total' => $total]);
    }

    // Method to update quantity of a cart line
    public function updateQuantite(Request $request, $id)
    {
        $ligne = LignePanier::findOrFail($id);

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $ligne->quantity = $request->quantity;
        $ligne->subtotal = $ligne->unit_price * $request->quantity;
        $ligne->save();

        $this->recalculatePanier($ligne->panier);

        return $this->apiResponse(null, 'Quantity updated');
    }

    // Method to remove a cart line
    public function destroy($id)
    {
        $ligne = LignePanier::findOrFail($id);
        $panier = $ligne->panier;

        $ligne->delete();

        $this->recalculatePanier($panier);

        return $this->apiResponse(null, 'Removed');
    }

    // Method to add a customized dish to cart
    public function addPlatPersonnalise(Request $request)
    {
        $request->validate([
            'customized_dish_id' => 'required|exists:plat_personnalises,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $plat = PlatPersonnalise::findOrFail($request->customized_dish_id);

        $panier = $this->getActivePanier($request->user());

        $subtotal = $plat->total * $request->quantity;

        LignePanier::create([
            'panier_id' => $panier->id,
            'customized_dish_id' => $plat->id,
            'quantity' => $request->quantity,
            'unit_price' => $plat->total,
            'subtotal' => $subtotal
        ]);

        $this->recalculatePanier($panier);

        return $this->apiResponse(null, 'Added to cart');
    }
}

