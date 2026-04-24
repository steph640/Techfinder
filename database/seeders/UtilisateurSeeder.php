<?php

namespace Database\Seeders;

use App\Models\Utilisateur;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UtilisateurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Utilisateur::factory()
            ->count(5)
            ->state([
                'role_user' => 'admin',
                'etat_user' => 'actif',

            ])
            ->create();

        Utilisateur::factory()
            ->count(35)
            ->state([
                'role_user' => 'technicien',
                'etat_user' => 'actif',
            ])
            ->create();

        Utilisateur::factory()
            ->count(55)
            ->state([
                'role_user' => 'client',
                'etat_user' => 'actif',
            ])
            ->create();
    }
}
