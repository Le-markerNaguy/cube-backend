<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LigneCommande extends Model
{
    use HasFactory;

    protected $table = 'ligne_commandes';

    protected $fillable = [
        'commande_id',
        'plat_id',                 // if simple dish
        'customized_dish_id',      // if customized dish
        'variation_id',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    // 🔹 One order line belongs to an order
    public function commande()
    {
        return $this->belongsTo(Commande::class, 'commande_id');
    }

    // 🔹 Order line for simple dish
    public function plat()
    {
        return $this->belongsTo(Plat::class, 'plat_id');
    }

    // 🔹 Order line for customized dish
    public function platPersonnalise()
    {
        return $this->belongsTo(PlatPersonnalise::class, 'plat_personnalise_id');
    }

    // 🔹 Variation (if exists)
    public function variation()
    {
        return $this->belongsTo(VariationPlat::class, 'variation_id');
    }

    /*
    |--------------------------------------------------------------------------
    | AUTO CALCULATE TOTAL
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        static::saving(function ($ligne) {
            $ligne->total_price = $ligne->quantity * $ligne->unit_price;
        });
    }
}
