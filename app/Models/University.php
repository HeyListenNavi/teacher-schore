<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class University extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar masivamente.
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
    ];

    /**
     * Una universidad tiene muchos campus.
     */
    public function campuses(): HasMany
    {
        return $this->hasMany(Campus::class);
    }
}