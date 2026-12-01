<?php

namespace Database\Factories;

use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Produit>
 */
class ProduitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => $this->faker->word,
            'description' => $this->faker->sentence,
            'lien_image' => $this->faker->imageUrl(),
            'prix' => $this->faker->randomFloat(2, 1, 100),
            'tva' => $this->faker->randomFloat(2, 0, 20),
        ];
    }
}
