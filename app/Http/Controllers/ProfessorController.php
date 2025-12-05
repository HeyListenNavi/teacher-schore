<?php

namespace App\Http\Controllers;

use App\Models\Professor;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfessorController extends Controller
{
    /**
     * Muestra la lista de resultados de la búsqueda.
     */
    public function index(Request $request)
    {
        $query = Professor::with('campus.university', 'reviews');

        // Filtrar por ID de Universidad
        if ($request->filled('university_id')) {
            $query->whereHas('campus', function ($q) use ($request) {
                $q->where('university_id', $request->input('university_id'));
            });
        }

        // Filtrar por ID de Campus
        if ($request->filled('campus_id')) {
            $query->where('campus_id', $request->input('campus_id'));
        }

        // Filtrar por Nombre
        if ($request->filled('query')) {
            $searchString = $request->input('query');
            $query->where('name', 'like', '%' . $searchString . '%');
        }

        // Obtener los profesores y calcular el promedio de rating (AVG)
        $professors = $query
            ->withAvg('reviews', 'rating')
            ->paginate(15);

        return view('professors.index', compact('professors'));
    }

    /**
     * Muestra el perfil detallado de un profesor.
     */
    public function show(Request $request, Professor $professor)
    {
        // 1. Cargar relaciones
        $professor->load('campus.university', 'courses', 'reviews.user');
        
        // 2. Calcular la calificación promedio (AVG)
        $averageRating = $professor->reviews()->avg('rating');
        
        // 3. Verificar si el usuario ya ha comentado
        $hasReviewed = Auth::check() 
            ? $professor->reviews()->where('user_id', Auth::id())->exists() 
            : false;

        // 4. Lógica de Ordenamiento de Reseñas (SOLUCIÓN DEL ERROR)
        // Capturamos el parámetro 'sort' de la URL (default: 'recent')
        $sort = $request->query('sort', 'recent');
        
        // Iniciamos la consulta sobre las reviews de este profesor
        $reviewsQuery = $professor->reviews()->with('user');

        // Aplicamos el ordenamiento según el filtro seleccionado
        switch ($sort) {
            case 'oldest':
                $reviewsQuery->oldest(); // Orden ascendente por fecha
                break;
            case 'highest':
                $reviewsQuery->orderByDesc('rating'); // Mayor calificación primero
                break;
            case 'lowest':
                $reviewsQuery->orderBy('rating'); // Menor calificación primero
                break;
            default: // 'recent'
                $reviewsQuery->latest(); // Orden descendente por fecha (lo más nuevo)
                break;
        }

        // Ejecutamos la consulta para obtener la colección
        $reviews = $reviewsQuery->get();

        // Enviamos $reviews a la vista junto con las otras variables
        return view('professors.show', compact('professor', 'averageRating', 'hasReviewed', 'reviews'));
    }
    
    /**
     * Almacena una nueva Review (calificación y comentario).
     */
    public function storeReview(Request $request, Professor $professor)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);
        
        if ($professor->reviews()->where('user_id', Auth::id())->exists()) {
            return back()->with('error', 'Ya has dejado una calificación para este profesor.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'professor_id' => $professor->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', '¡Gracias por tu calificación!');
    }
}