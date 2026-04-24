<?php

namespace Database\Seeders;

use App\Models\Competence;
use App\Models\Intervention;
use App\Models\Utilisateur;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InterventionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = Utilisateur::where('role_user', 'client')->pluck('code_user')->all();
        $techniciens = Utilisateur::where('role_user', 'technicien')->pluck('code_user')->all();
        $competences = Competence::pluck('code_comp')->all();

        if (empty($clients) || empty($techniciens) || empty($competences)) {
            return;
        }

        $faker = fake();

        for ($i = 0; $i < 100; $i++) {
            Intervention::create([
                'date_int' => $faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
                'note_int' => $faker->numberBetween(0, 10),
                'commentaire_int' => $faker->optional()->paragraph(),
                'code_user_client' => $faker->randomElement($clients),
                'code_user_techn' => $faker->randomElement($techniciens),
                'code_comp' => $faker->randomElement($competences),
            ]);
        }
    }
}
