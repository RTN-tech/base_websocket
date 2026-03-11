<?php

namespace App\Models\GestionModules;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeParcour extends Model
{
    use SoftDeletes;

    protected $table = 'types_parcours';

    protected $fillable = [
        'code',
        'libelle',
    ];

    /**
     * Obtenir les parcours associés à ce type.
     */
    public function parcours(): HasMany
    {
        return $this->hasMany(Parcour::class, 'type_parcours_id');
    }
}
