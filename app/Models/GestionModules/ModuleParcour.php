<?php

namespace App\Models\GestionModules;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModuleParcour extends Model
{
    use SoftDeletes;

    protected $table = 'module_parcours';

    protected $fillable = [
        'parcours_id',
        'module_pedagogique_id',
        'ordre',
    ];

    public function parcour(): BelongsTo
    {
        return $this->belongsTo(Parcour::class);
    }

    public function modulePedagogique(): BelongsTo
    {
        return $this->belongsTo(ModulePedagogique::class);
    }
}
