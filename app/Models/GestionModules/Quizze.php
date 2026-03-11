<?php

namespace App\Models\GestionModules;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quizze extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'module_pedagogique_id',
        'titre',
        'description',
        'type',
        'obligatoire',
        'seuil_reussite',
        'duree_limite',
        'tentative_max',
        'ordre',
    ];

    protected $casts = [
        'obligatoire' => 'boolean',
        'seuil_reussite' => 'integer',
        'duree_limite' => 'integer',
        'tentative_max' => 'integer',
        'ordre' => 'integer',
    ];

    public function modulePedagogique()
    {
        return $this->belongsTo(ModulePedagogique::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'quiz_id')->orderBy('ordre');
    }

    public function tentatives()
    {
        return $this->hasMany(TentativeQuizze::class, 'quiz_id');
    }

    /**
     * La progression de l'utilisateur sur ce quiz (status terminé ou non).
     */
    public function progression()
    {
        return $this->hasOne(Progression::class, 'quiz_id')->where('user_id', auth()->id());
    }
}
