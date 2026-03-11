<?php

namespace App\Models\GestionModules;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'quiz_id',
        'enonce',
        'type',
        'explication',
        'ordre',
    ];

    protected $casts = [
        'ordre' => 'integer',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quizze::class, 'quiz_id');
    }

    public function reponseAttendues()
    {
        return $this->hasMany(ReponseAttendue::class);
    }

    public function reponseSoumises()
    {
        return $this->hasMany(ReponseSoumise::class);
    }
}