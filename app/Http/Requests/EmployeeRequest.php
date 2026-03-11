<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'numero'=> 'nullable|numeric|min:0',
            'matricule'=> 'nullable|string|max:255',
            'photo'=> 'nullable|string|max:255',
            'nom'=> 'required|max:255',
            'prenoms'=> 'nullable|string|max:255',
            'sexe'=> 'nullable|string|max:10',
            'adresse'=> 'nullable|string|max:255',
            'telephone'=> 'nullable|numeric|min:0',
            'date_naissance'=> 'nullable|date',
            'lieu_naissance'=> 'nullable|string|max:255',
            // 'no_cin'=> "required|unique:employes,no_cin".( $this->id ? ",$this->id" : ""),
            'no_cin'=> "nullable",
            'date_cin'=> 'nullable|date|after_or_equal:date_naissance',
            'lieu_cin'=> 'nullable|string|max:255',
//            'blouse'=> 'nullable|string|max:255',
            'fonction_id'=> 'required|exists:fonctions,id',
            'affectation_id'=> 'required|exists:affectations,id',
            'heure_travail_id'=> 'required|exists:heure_travails,id',
            'remuneration_journaliere'=> 'nullable|string|max:255',
            'statut_employe'=> 'nullable|string|max:255',
            'notation'=> 'nullable|string|max:255',
            'heure_de_travail'=> 'nullable|string|max:255',
//            'campagne_id'=> 'required|exists:campagnes,id',
            'station_id'=> 'required|exists:stations,id',
            'etat_suppression'=> 'nullable|string|max:255',
            'annee_travail'=> 'nullable|numeric',
            'pieces_jointe'=> 'nullable|file',
            'photo_file' => 'nullable|file',
            'pj_file' => 'nullable|array',
            'pj_file.*' => 'file',
        ];
    }
}
