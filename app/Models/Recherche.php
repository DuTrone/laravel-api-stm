<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recherche extends Model
{
    protected $fillable = [
        'ville_depart',
        'ville_arrivee'
    ];
}
