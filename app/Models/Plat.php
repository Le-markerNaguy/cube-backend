<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plat extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image',
        'type',
        'base_price',
        'is_active'
    ];

    // Ici on ajoute l'attribut calculé à retourner dans le JSON
    protected $appends = ['image_url'];

    // Relation avec les variations
    public function variations()
    {
        return $this->hasMany(VariationPlat::class);
    }

    // Attribut calculé : image_url
    public function getImageUrlAttribute()
    {
        return $this->image 
            ? asset('storage/' . $this->image)
            : null;
    }
}
