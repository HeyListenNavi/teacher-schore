<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Review;
use App\Models\User;
use App\Models\Professor;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Review>
 */
class ReviewFactory extends Factory
{
    protected $model = Review::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // foreign keys: Asigna IDs de Usuario y Profesor existentes
            'user_id' => User::factory(), 
            'professor_id' => Professor::factory(), 
            // Calificación aleatoria entre 1 y 5
            'rating' => $this->faker->numberBetween(1, 5), 
            // 80% de probabilidad de incluir un comentario
            'comment' => $this->faker->boolean(80) ? $this->faker->sentence(15) : null, 
        ];
    }
}