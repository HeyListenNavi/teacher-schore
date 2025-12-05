<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Professor extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar masivamente.
     * @var array<int, string>
     */
    protected $fillable = [
        'campus_id',
        'name',
        'department',
        'description',
    ];

    /**
     * Un profesor pertenece a un campus.
     */
    public function campus(): BelongsTo
    {
        return $this->belongsTo(Campus::class);
    }

    /**
     * Un profesor tiene muchas reviews (calificaciones).
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Un profesor imparte muchos cursos (Relación Muchos a Muchos).
     */
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class);
    }
}