<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Client;

class Voyage extends Model
{
    protected $fillable = [
        'ville_depart',
        'ville_arrivee',
        'trajet',
        'date_depart',
        'heure_depart',
        'bus_id',
        'prix',
        'agence_id'
    ];

    public function users()
    {
        return $this->belongsToMany(User::class,'voyages_users');
    }

    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }

    public function agence()
    {
        return $this->belongsTo(Agence::class);
    }
    public function clients()
    {
        return $this->belongsToMany(Client::class, 'voyages_users', 'voyage_id', 'user_id');
    }
}
