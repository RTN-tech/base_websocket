<?php

namespace App\Models\GestionModules;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Certification extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Attributs assignables en masse
     */
    protected $fillable = [
        'user_id',
        'module_pedagogique_id',
        'parcours_id',
        'numero_unique',
        'verification_token',
        'date_emission',
        'date_expiration',
        'statut',
        'pdf_path',
        'certification_parent_id',
    ];

    /**
     * Casts automatiques
     */
    protected $casts = [
        'date_emission'   => 'date',
        'date_expiration' => 'date',
    ];

    /**
     * Statuts possibles
     */
    public const STATUT_ACTIF   = 'actif';
    public const STATUT_EXPIRE  = 'expire';
    public const STATUT_REVOQUE = 'revoque';

    /* ============================
     | Relations
     |============================
     */

    /**
     * Propriétaire du certificat
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Module pédagogique lié
     */
    public function modulePedagogique()
    {
        return $this->belongsTo(ModulePedagogique::class);
    }

    /**
     * Parcours lié
     */
    public function parcours()
    {
        return $this->belongsTo(Parcours::class);
    }

    /**
     * Certificat parent (renouvellement)
     */
    public function parent()
    {
        return $this->belongsTo(self::class, 'certification_parent_id');
    }

    /**
     * Renouvellements du certificat
     */
    public function renouvellements()
    {
        return $this->hasMany(self::class, 'certification_parent_id');
    }

    /* ============================
     | Scopes utiles
     |============================
     */

    /**
     * Certificats actifs
     */
    public function scopeActifs($query)
    {
        return $query->where('statut', self::STATUT_ACTIF);
    }

    /**
     * Certificats expirés
     */
    public function scopeExpires($query)
    {
        return $query->where('statut', self::STATUT_EXPIRE);
    }

    /**
     * Certificats valides (actif + non expiré)
     */
    public function scopeValides($query)
    {
        return $query
            ->where('statut', self::STATUT_ACTIF)
            ->where(function ($q) {
                $q->whereNull('date_expiration')
                    ->orWhere('date_expiration', '>=', now());
            });
    }

    /* ============================
     | Accesseurs & Helpers
     |============================
     */

    /**
     * Vérifie si le certificat est expiré
     */
    public function estExpire(): bool
    {
        return $this->date_expiration !== null
            && $this->date_expiration->isPast();
    }

    /**
     * Vérifie si le certificat est valide
     */
    public function estValide(): bool
    {
        return $this->statut === self::STATUT_ACTIF && ! $this->estExpire();
    }

    /**
     * URL publique de vérification (QR)
     */
    public function getVerificationUrlAttribute(): string
    {
        return route('certifications.verify', $this->verification_token);
    }
}
