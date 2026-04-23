<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    protected $fillable = [
        'numero_bus',
        'nbre_place'
    ];

    public function voyages()
    {
        return $this->hasMany(Voyage::class);
    }
}
