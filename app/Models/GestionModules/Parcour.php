<?php

namespace App\Models\GestionModules;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use Illuminate\Support\Facades\Storage;

class Parcour extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'type_parcours_id',
        'nom',
        'description',
        'photo',
    ];

    protected $appends = ['photo_url'];

    /**
     * Obtenir l'URL complète de la photo pour l'affichage.
     */
    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }

    /**
     * Obtenir le type de ce parcours.
     */
    public function typeParcour(): BelongsTo
    {
        return $this->belongsTo(TypeParcour::class, 'type_parcours_id');
    }

    /**
     * Les modules pédagogiques de ce parcours.
     */
    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(ModulePedagogique::class, 'module_parcours', 'parcours_id', 'module_pedagogique_id')
            ->withPivot('ordre')
            ->withTimestamps()
            ->orderByPivot('ordre');
    }

    /**
     * Les progressions des utilisateurs sur ce parcours.
     */
    public function progressions()
    {
        return $this->hasMany(Progression::class, 'parcour_id');
    }
}
