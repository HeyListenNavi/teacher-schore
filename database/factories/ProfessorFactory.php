<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Professor;
use App\Models\Campus;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Professor>
 */
class ProfessorFactory extends Factory
{
    protected $model = Professor::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // foreign key: Asigna un Campus existente o crea uno nuevo si es necesario
            'campus_id' => Campus::factory(), 
            // Genera nombres realistas
            'name' => $this->faker->name('male' | 'female'), 
            // Selecciona un departamento común al azar
            'department' => $this->faker->randomElement(['Ciencias de la Computación', 'Ingeniería Civil', 'Humanidades', 'Administración', 'Matemáticas', 'Física']),
            // Genera una descripción de 2 párrafos (puede ser NULL)
            'description' => $this->faker->boolean(80) ? $this->faker->paragraph(2) : null,
        ];
    }
}