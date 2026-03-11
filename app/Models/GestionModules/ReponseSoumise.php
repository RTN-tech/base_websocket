<?php

namespace App\Models\GestionModules;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReponseSoumise extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tentative_quiz_id',
        'question_id',
        'valeur_saisie',
        'correcte',
    ];

    protected $casts = [
        'correcte' => 'boolean',
    ];

    public function tentativeQuiz()
    {
        return $this->belongsTo(TentativeQuizze::class, 'tentative_quiz_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}