<?php

namespace Database\Seeders;

use App\Models\Competence;
use App\Models\Utilisateur;
use App\Models\UserCompetence;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserCompetenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = Utilisateur::all();
        $competences = Competence::all();

        if ($users->isEmpty() || $competences->isEmpty()) {
            return;
        }

        foreach ($users as $user) {
            $randomComps = $competences->random(rand(2, 4));

            foreach ($randomComps as $competence) {
                UserCompetence::firstOrCreate([
                    'code_user' => $user->code_user,
                    'code_comp' => $competence->code_comp,
                ]);
            }
        }
    }
}
