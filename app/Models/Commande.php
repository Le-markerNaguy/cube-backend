<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


    class Commande extends Model
{
    protected $fillable = [
        'user_id',
        'panier_id',
        'total',
        'delivery_address',
        'order_status',
        'order_date',
        'departure_delivery_date',
        'delivered_date'
    ];

    public function lignes()
    {
        return $this->hasMany(LigneCommande::class);
    }

    public function paiement()
    {
        return $this->hasOne(Paiement::class);
    }

    public function getDureeLivraisonAttribute()
{
    if ($this->date_depart_livraison && $this->date_livree) {
        return $this->date_livree
            ->diffInMinutes($this->date_depart_livraison);
    }

    return null;
}

}


