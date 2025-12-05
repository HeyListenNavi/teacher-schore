<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\University;
use App\Models\Campus;
use App\Models\Professor;
use App\Models\Course;
use App\Models\Review;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Crear un usuario de prueba (para inicio de sesión)
        User::factory()->create([
            'name' => 'Estudiante de Prueba',
            'email' => 'estudiante@test.com',
        ]);
        
        // 2. Crear 20 usuarios genéricos para generar Reviews
        User::factory(20)->create();
        
        // Obtener todos los IDs de usuario disponibles para las reseñas
        $userIds = User::pluck('id'); 

        // 3. Crear 5 Universidades
        University::factory(5)->create()->each(function ($university) use ($userIds) {
            
            // 4. Cada Universidad tendrá entre 2 y 4 Campus
            Campus::factory(rand(2, 4))->for($university)->create()->each(function ($campus) use ($userIds) {
                
                // 5. Cada Campus tendrá entre 10 y 20 Profesores
                Professor::factory(rand(10, 20))->for($campus)->create()->each(function ($professor) use ($userIds) {
                    
                    // 6. Asignar Materias (Cursos)
                    $courses = Course::factory(5)->create();
                    $professor->courses()->attach(
                        $courses->random(rand(1, 3))->pluck('id')->toArray()
                    );
                    
                    // 7. Crear Reviews (Calificaciones) para cada Profesor (LÓGICA CORREGIDA)
                    $numberOfReviews = rand(5, 15);

                    // Seleccionar IDs de usuario ÚNICOS para la cantidad de reseñas deseadas
                    $uniqueUserIdsForReviews = $userIds->shuffle()->take($numberOfReviews);

                    // Crear una reseña por cada ID de usuario único seleccionado
                    foreach ($uniqueUserIdsForReviews as $userId) {
                        Review::factory()->create([
                            'professor_id' => $professor->id,
                            'user_id' => $userId,
                        ]);
                    }
                });
            });
        });
    }
}