<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            [
                'label' => 'Administrateur',
                'alias' => 'admin',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'label' => 'Chauffeur',
                'alias' => 'chauffeur',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'label' => 'Comptable',
                'alias' => 'comptable',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'label' => 'Membre équipe',
                'alias' => 'mbre_equipe',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
