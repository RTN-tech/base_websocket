<?php

namespace App\Models\GestionModules;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ModulePedagogique extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'titre',
        'description',
        'niveau',
        'seuil_reussite',
        'statut',
    ];

    /**
     * Les leçons de ce module.
     */
    public function lecons(): HasMany
    {
        return $this->hasMany(Lecon::class, 'module_pedagogique_id')->orderBy('ordre');
    }

    /**
     * Les quiz de ce module.
     */
    public function quizzes(): HasMany
    {
        return $this->hasMany(Quizze::class, 'module_pedagogique_id')->orderBy('ordre');
    }

    /**
     * Les parcours qui contiennent ce module.
     */
    public function parcours(): BelongsToMany
    {
        return $this->belongsToMany(Parcour::class, 'module_parcours', 'module_pedagogique_id', 'parcours_id')
                    ->withPivot('ordre')
                    ->withTimestamps();
    }

    /**
     * Les progressions des utilisateurs sur ce module.
     */
    public function progressions()
    {
        return $this->hasMany(Progression::class, 'module_pedagogique_id');
    }
}
