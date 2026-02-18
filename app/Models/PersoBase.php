<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PersoBase extends Model
{
    use HasFactory;

    protected $table = 'perso_bases';

    protected $fillable = [
        'plat_personnalise_id',
        'base_id',             // reference to base dish
        'variation_id',        // size (small/medium/large)
        'quantity',
        'calculated_price',    // calculated price
    ];

    protected $casts = [
        'quantity' => 'integer',
        'calculated_price' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    // 🔹 Belongs to a customized dish
    public function platPersonnalise()
    {
        return $this->belongsTo(PlatPersonnalise::class, 'plat_personnalise_id');
    }

    // 🔹 References the base dish
    public function base()
    {
        return $this->belongsTo(Plat::class, 'base_id');
    }

    // 🔹 References the variation
    public function variation()
    {
        return $this->belongsTo(VariationPlat::class, 'variation_id');
    }
}
