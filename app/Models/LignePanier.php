<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LignePanier extends Model
{
    protected $fillable = [
        'panier_id',
        'plat_id',
        'customized_dish_id',
        'quantity',
        'unit_price',
        'subtotal'
    ];

    public function panier()
    {
        return $this->belongsTo(Panier::class);
    }

    public function plat()
    {
        return $this->belongsTo(Plat::class);
    }
}

