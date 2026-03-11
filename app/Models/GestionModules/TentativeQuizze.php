<?php

namespace App\Models\GestionModules;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TentativeQuizze extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'quiz_id',
        'score',
        'statut',
    ];

    protected $casts = [
        'score' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function quiz()
    {
        return $this->belongsTo(Quizze::class, 'quiz_id');
    }

    public function reponseSoumises()
    {
        return $this->hasMany(ReponseSoumise::class, 'tentative_quiz_id');
    }
}