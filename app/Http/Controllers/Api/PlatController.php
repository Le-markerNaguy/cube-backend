<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Plat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlatController extends Controller
{
    // GET /api/plats
    public function index()
    {
        return $this->apiResponse(Plat::with('variations')->get());
    }

    // POST /api/plats
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required|in:menu,base,accommodation,supplement',
            'base_price' => 'nullable|numeric',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'variations' => 'array'
        ]);

        // Upload image
        $imagePath = $request->file('image')->store('dishes', 'public');

        $dish = Plat::create([
            'name' => $request->name,
            'description' => $request->description,
            'type' => $request->type,
            'base_price' => $request->type === 'menu' ? $request->base_price : null,
            'image' => $imagePath
        ]);

        if ($request->type !== 'menu') {
            foreach ($request->variations as $variation) {
                $dish->variations()->create([
                    'name' => $variation['name'],
                    'price' => $variation['price']
                ]);
            }
        }

        return $this->apiResponse($dish->load('variations'), 'Dish created', true, 201);
    }

    // PATCH /api/plats/{id}
    public function update(Request $request, $id)
    {
        $dish = Plat::findOrFail($id);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($dish->image) {
                Storage::disk('public')->delete($dish->image);
            }

            $imagePath = $request->file('image')->store('dishes', 'public');
            $dish->image = $imagePath;
        }

        $dish->update($request->only([
            'name',
            'description',
            'base_price',
            'is_active'
        ]));

        $dish->save();

        return $this->apiResponse($dish->load('variations'));
    }

    // DELETE /api/plats/{id}
    public function destroy($id)
    {
        $dish = Plat::findOrFail($id);

        if ($dish->image) {
            Storage::disk('public')->delete($dish->image);
        }

        $dish->delete();

        return $this->apiResponse(null, 'Dish deleted');
    }
}


