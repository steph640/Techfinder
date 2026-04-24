<?php

namespace Database\Seeders;

use App\Models\Competence;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompetenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $competences = [
            [
                'label_comp' => 'Réseau',
                'description_comp' => 'Installation, configuration et maintenance des réseaux locaux et distants.',
            ],
            [
                'label_comp' => 'Sécurité',
                'description_comp' => 'Audit, protection et surveillance des systèmes informatiques.',
            ],
            [
                'label_comp' => 'Développement web',
                'description_comp' => 'Création et maintenance d’applications web responsives.',
            ],
            [
                'label_comp' => 'Base de données',
                'description_comp' => 'Conception, administration et optimisation de bases de données.',
            ],
            [
                'label_comp' => 'Assistance utilisateur',
                'description_comp' => 'Support technique et résolution des incidents utilisateurs.',
            ],
        ];

        foreach ($competences as $data) {
            Competence::create($data);
        }

        Competence::factory(100)->create();
    }
}
