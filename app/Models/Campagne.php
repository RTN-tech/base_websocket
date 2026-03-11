<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campagne extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $guarded = ['created_at', 'update_at'];

    protected  $casts = [
        "date_debut_campagne" => "datetime",
        "active" => "boolean"
    ];

    public static function toList()
    {
        return Campagne::query()->orderBy('created_at', 'desc')
            ->get()
            ->map(fn ($d) => ["value" => $d->id, "label" => $d->annee_campagne]);
    }

    public function toArray()
    {
        return [
            ...parent::toArray(),
            "date_debut_campagne_str" => $this->date_debut_campagne?->format("d-m-Y"),
            "prix_en_vigueur_str" => number_format($this->prix_en_vigueur, 2, ',', ' ')
        ];
    }

    public static function getDefault()
    {
        return Campagne::query()->where("active", true)->first();
    }

}
