<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InscriptionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "employes" => [
                "id" => $this->employe->id,
                "nom" => $this->employe->nom,
                "prenoms" => $this->employe->prenoms,
                "numero" => $this->employe->numero,
                "matricule" => $this->employe->matricule,
                "sexe" => $this->employe->sexe,
                "adresse" => $this->employe->adresse,
                "telephone" => $this->employe->telephone,
                "date_naissance" => $this->employe->date_naissance,
                "lieu_naissance" => $this->employe->lieu_naissance,
                "no_cin" => $this->employe->no_cin,
                "photo" => $this->employe->photo,
            ],
            "fonction" => $this->fonction->nom_fonction,
            "affectation" => $this->affectation->nom_affectation,
            "heure_travail" => $this->heureTravail->designation,
            "station" => $this->station->nom_station,
            "matricule" => $this->matricule,
            "salaire" => $this->salaire
        ];
    }
}
