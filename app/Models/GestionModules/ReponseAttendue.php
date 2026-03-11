<?php

namespace App\Models\GestionModules;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReponseAttendue extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'question_id',
        'valeur',
        'est_correcte',
    ];

    protected $casts = [
        'est_correcte' => 'boolean',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}