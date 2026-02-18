<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VariationPlat extends Model
{
      protected $fillable = [
        'plat_id',
        'name',
        'price'
    ];

    public function plat()
    {
        return $this->belongsTo(Plat::class);
    }
}
