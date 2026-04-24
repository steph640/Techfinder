<?php

namespace Database\Factories;

use App\Models\Competence;
use App\Models\Utilisateur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Intervention>
 */
class InterventionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'date_int' => $this->faker->date(),
            'note_int' => $this->faker->numberBetween(0, 10),
            'commentaire_int' => $this->faker->optional()->paragraph(),
            'code_user_client' => Utilisateur::factory(),
            'code_user_techn' => Utilisateur::factory(),
            'code_comp' => Competence::factory(),
        ];
    }
}
