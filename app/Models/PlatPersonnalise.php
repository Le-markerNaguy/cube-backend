<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatPersonnalise extends Model
{
    protected $fillable = ['user_id', 'total'];

    public function base()
    {
        return $this->hasOne(PersoBase::class);
    }

    public function accompagnements()
    {
        return $this->hasMany(PersoAccompagnement::class);
    }

    public function supplements()
    {
        return $this->hasMany(PersoSupplement::class);
    }
}

