<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar masivamente.
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'professor_id',
        'rating',
        'comment',
    ];

    /**
     * Una review pertenece a un usuario (estudiante).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Una review pertenece a un profesor.
     */
    public function professor(): BelongsTo
    {
        return $this->belongsTo(Professor::class);
    }
}