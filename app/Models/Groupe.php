<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Groupe extends Basemodel
{
    protected $fillable = ['nom', 'user_id'];

    /**
     * Relation: Créateur du groupe
     */
    public function createur(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relation: Utilisateurs membres du groupe
     */
    public function users(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(User::class, 'groupe_user');
    }
}
