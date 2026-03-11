<?php

namespace App\Models\GestionModules;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Progression extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Attributs assignables
     */
    protected $fillable = [
        'user_id',
        'parcour_id',
        'module_pedagogique_id',
        'lecon_id',
        'quiz_id',
        'temps_passe',
        'est_terminee',
        'taux_progression',
        'date_completion',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'est_terminee'   => 'boolean',
        'taux_progression' => 'float',
        'date_completion'=> 'datetime',
    ];

    /* ============================
     | Relations
     |============================
     */

    public function parcour()
    {
        return $this->belongsTo(Parcour::class);
    }

    public function modulePedagogique()
    {
        return $this->belongsTo(ModulePedagogique::class);
    }

    public function lecon()
    {
        return $this->belongsTo(Lecon::class);
    }

    public function quiz()
    {
        return $this->belongsTo(Quizze::class);
    }

    /* ============================
     | Scopes
     |============================
     */

    public function scopeTerminees($query)
    {
        return $query->where('est_terminee', true);
    }

    /* ============================
     | Helpers métier
     |============================
     */

    public function marquerCommeTerminee(): void
    {
        if (! $this->est_terminee) {
            $this->update([
                'est_terminee'   => true,
                'date_completion'=> now(),
            ]);
        }
    }

    public function ajouterTemps(int $secondes): void
    {
        $this->increment('temps_passe', $secondes);
    }
}
