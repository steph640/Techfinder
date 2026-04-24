<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Competence>
 */
class CompetenceFactory extends Factory
{
    /**
     * Defini l'etat par défaut du model.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'label_comp' => $this->faker->word(),
            'description_comp' => $this->faker->sentence()
        ];
    }
}
