<?php

namespace App\Models\GestionModules;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lecon extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'module_pedagogique_id',
        'titre',
        'type',
        'obligatoire',
        'description',
        'ordre',
    ];

    protected $casts = [
        'obligatoire' => 'boolean',
        'description' => 'string',
    ];

    /**
     * Le module auquel appartient cette leçon.
     */
    public function modulePedagogique(): BelongsTo
    {
        return $this->belongsTo(ModulePedagogique::class, 'module_pedagogique_id');
    }

    /**
     * Les ressources de cette leçon.
     */
    public function ressources(): HasMany
    {
        return $this->hasMany(Ressource::class, 'lecon_id')->orderBy('ordre');
    }

    /**
     * La progression de l'utilisateur sur cette leçon.
     */
    public function progression()
    {
        return $this->hasOne(Progression::class)->where('user_id', auth()->id());
    }
}
