<?php

namespace App\Models\GestionModules;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class InscriptionParcour extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'inscription_parcours';

    /**
     * Attributs assignables
     */
    protected $fillable = [
        'user_id',
        'parcours_id',
        'mode_inscription',
        'statut',
        'progression_id',
        'date_debut',
        'date_fin',
        'source_completion',
    ];

    /**
     * Casts automatiques
     */
    protected $casts = [
        'date_debut'  => 'datetime',
        'date_fin'    => 'datetime',
    ];

    /**
     * Constantes métier
     */
    public const STATUT_EN_COURS  = 'en_cours';
    public const STATUT_TERMINE   = 'termine';
    public const STATUT_ABANDONNE = 'abandonne';

    public const MODE_AUTO       = 'auto';
    public const MODE_ENCADRANT  = 'encadrant';

    /* ============================
     | Relations
     |============================
     */

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function parcours()
    {
        return $this->belongsTo(Parcour::class);
    }

    public function progression()
    {
        return $this->belongsTo(Progression::class, 'progression_id');
    }

    /* ============================
     | Scopes
     |============================
     */

    public function scopeEnCours($query)
    {
        return $query->where('statut', self::STATUT_EN_COURS);
    }

    public function scopeTermines($query)
    {
        return $query->where('statut', self::STATUT_TERMINE);
    }

    /* ============================
     | Helpers métier
     |============================
     */

    public function estTermine(): bool
    {
        return $this->statut === self::STATUT_TERMINE;
    }

    public function demarrer(): void
    {
        if ($this->date_debut === null) {
            $this->update(['date_debut' => now()]);
        }
    }

    public function terminer(string $source = self::MODE_AUTO): void
    {
        $this->update([
            'statut'            => self::STATUT_TERMINE,
            'progression'       => 100,
            'date_fin'          => now(),
            'source_completion' => $source,
        ]);
    }
}
