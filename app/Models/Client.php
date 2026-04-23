<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Client extends Model
{
    use HasApiTokens;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'tel',
        'password'
    ];

    public function voyages()
    {
        return $this->belongsToMany(Voyage::class, 'voyages_users');
    }
}
