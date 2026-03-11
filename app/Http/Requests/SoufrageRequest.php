<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SoufrageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $campagneId = $this->current_campagne?->id;
        $soufrageId = $this->route('soufrage')?->id;

        return [
            'date_soufrage' => 'nullable|date',
            'boxsoufre_id' => 'required|exists:boxsoufres,id',
            'nombre_caissette' => 'required|string',
            'numero_ordre_soufrage' => [
                'required',
                'string',
                Rule::unique('soufrages', 'numero_ordre_soufrage')
                    ->where('campagne_id', $campagneId)
                    ->ignore($soufrageId),
            ],
            'quantite_soufre_par_tonne' => 'required|numeric|min:1',
            'quantite_litchis' => 'required|numeric|min:1',
            'quantite_soufre' => 'required|numeric|min:1',
            'date_heure_debut' => 'required|date',
            'temps_soufrage' => 'required|numeric|min:1',
            'date_heure_fin' => 'required|date',
            'nombre_caissette_id' => 'required|array',
            'nombre_caissette_id.*' => 'exists:nombre_caissettes,id',
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->numero_ordre_soufrage && is_numeric($this->numero_ordre_soufrage)) {
            $numero = (int) $this->numero_ordre_soufrage;
            $formatted = str_pad($numero, 3, '0', STR_PAD_LEFT);
            
            $this->merge([
                'numero_ordre_soufrage' => $formatted,
            ]);
        }
    }

    /**
     * Messages d'erreur personnalisés.
     */
    public function messages(): array
    {
        return [
            'date_soufrage.date' => 'La date de soufrage doit être une date valide.',

            'boxsoufre_id.required' => 'Le champ box de soufre est obligatoire.',
            'boxsoufre_id.exists' => 'Le box de soufre sélectionné est invalide.',

            'nombre_caissette.required' => 'Le nombre de caissettes est obligatoire.',
            'nombre_caissette.string' => 'Le nombre de caissettes doit être une valeur valide.',

            'numero_ordre_soufrage.required' => 'Le numéro d’ordre du soufrage est obligatoire.',

            'numero_ordre_soufrage.unique' => 'Ce numéro d\'ordre de soufrage existe déjà pour cette campagne.',
            'numero_ordre_soufrage.string' => 'Le numéro d’ordre du soufrage doit être une chaîne de caractères.',

            'quantite_soufre_par_tonne.required' => 'La quantité de soufre par tonne est obligatoire.',
            'quantite_soufre_par_tonne.numeric' => 'La quantité de soufre par tonne doit être un nombre.',
            'quantite_soufre_par_tonne.min' => 'La quantité de soufre par tonne doit être au moins de 1.',

            'quantite_litchis.required' => 'La quantité de litchis est obligatoire.',
            'quantite_litchis.numeric' => 'La quantité de litchis doit être un nombre.',
            'quantite_litchis.min' => 'La quantité de litchis doit être au moins de 1.',

            'quantite_soufre.required' => 'La quantité de soufre est obligatoire.',
            'quantite_soufre.numeric' => 'La quantité de soufre doit être un nombre.',
            'quantite_soufre.min' => 'La quantité de soufre doit être au moins de 1.',

            'date_heure_debut.required' => 'La date et l’heure de début sont obligatoires.',
            'date_heure_debut.date' => 'La date et l’heure de début doivent être valides.',

            'temps_soufrage.required' => 'Le temps de soufrage est obligatoire.',
            'temps_soufrage.numeric' => 'Le temps de soufrage doit être un nombre.',
            'temps_soufrage.min' => 'Le temps de soufrage doit être supérieur à 0.',

            'date_heure_fin.required' => 'La date et l’heure de fin sont obligatoires.',
            'date_heure_fin.date' => 'La date et l’heure de fin doivent être valides.',

            'nombre_caissette_id.required' => 'La sélection des caissettes est obligatoire.',
            'nombre_caissette_id.array' => 'La sélection des caissettes doit être sous forme de liste.',
            'nombre_caissette_id.*.exists' => 'Une ou plusieurs caissettes sélectionnées sont invalides.',
        ];
    }
}
