<?php

namespace App\Models\GestionModules;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ressource extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'lecon_id',
        'type',
        'nom',
        'url',
        'contenu',
        'taille',
        'mime_type',
        'hash',
        'ordre',
    ];

    /**
     * La leçon à laquelle appartient cette ressource.
     */
    public function lecon(): BelongsTo
    {
        return $this->belongsTo(Lecon::class, 'lecon_id');
    }
}
