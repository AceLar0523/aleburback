<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionnaireResponse extends Model
{
    use HasFactory;

    /**
     * El nombre de la tabla asociada con el modelo.
     *
     * @var string
     */
    protected $table = 'questionnaire_responses';

    /**
     * Los atributos que se pueden asignar masivamente.
     * (¡Muy importante para que create() funcione!)
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'questionnaire_id',
        'student_profile_id',
        'user_id',
        'summary_score',
        'raw', // El JSON de respuestas
    ];

    /**
     * Los atributos que deben ser convertidos a tipos nativos.
     * Esto le dice a Laravel que 'raw' es un JSON.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'raw' => 'array', // o 'json'
        'submitted_at' => 'datetime',
    ];

    /**
     * Opcional: Relación con el Cuestionario (si tienes el modelo Questionnaire)
     */
    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class);
    }

    /**
     * Opcional: Relación con el Usuario (si tienes el modelo User)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
