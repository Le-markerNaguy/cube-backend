<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PersoAccompagnement extends Model
{
    use HasFactory;

    protected $table = 'perso_accompagnements';

    protected $fillable = [
        'plat_personnalise_id',
        'accompagnement_id',   // reference to accompaniment dish
        'variation_id',        // size if applicable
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

    // 🔹 References the accompaniment dish
    public function accompagnement()
    {
        return $this->belongsTo(Plat::class, 'accompagnement_id');
    }

    // 🔹 References the variation
    public function variation()
    {
        return $this->belongsTo(VariationPlat::class, 'variation_id');
    }
}
