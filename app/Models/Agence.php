<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agence extends Model
{
    protected $fillable = [
        'ville'
    ];

    public function voyages()
    {
        return $this->hasMany(Voyage::class);
    }
}
