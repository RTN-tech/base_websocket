<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExpeditionProvisoireRequest extends FormRequest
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

        $rules = [
            'date_depart_station' => ['required', 'date'],
            'heure_depart_station' => ['required'],
            'heure_arrivee_port' => ['nullable'],
            'destination' => ['required', 'string'],
            'numero_rayon' => ['nullable', 'string'],
            'conteneur_id' => ['nullable', 'integer', 'exists:conteneurs,id'],
            'numero_remorque' => ['required', 'string'],
            'vehicule_id' => ['required', 'integer', 'exists:vehicules,id'],
            'bateau_id' => ['required', 'integer', 'exists:bateaus,id'],
            'numero_plomb' => ['nullable', 'string'],
            'statut_info' => ['nullable', 'string'],

            'palettes' => ['required', 'array', 'min:1'],
            'palettes.*.id' => ['nullable', 'integer'],
            'palettes.*.colisage' => ['required'],
            'palettes.*.poids' => ['required', 'numeric'],
        ];

        foreach($this->input('palettes', []) as $key => $palette) {
            $uniqueRule = Rule::unique('expedition_palette', 'numero_palette')
                ->where('campagne_id', $campagneId)
                ->whereNull('deleted_at');

            if (!empty($palette['id'])) {
                $uniqueRule->ignore($palette['id']);
            }

            $rules["palettes.{$key}.numero_palette"] = ['required', 'string', $uniqueRule];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            // Champs généraux
            'date_depart_station.required' => 'La date de départ est obligatoire.',
            'heure_depart_station.required' => 'L’heure de départ station est obligatoire.',
            'destination.required' => 'La destination est obligatoire.',
            'numero_remorque.required' => 'Le numéro de remorque est obligatoire.',
            'vehicule_id.required' => 'Le véhicule est obligatoire.',
            'vehicule_id.exists' => 'Le véhicule sélectionné est invalide.',
            'bateau_id.required' => 'Le bateau est obligatoire.',
            'bateau_id.exists' => 'Le bateau sélectionné est invalide.',
            'conteneur_id.exists' => 'Le numéro de conteneur sélectionné est invalide.',

            // Palettes
            'palettes.required' => 'Vous devez ajouter au moins une palette.',
            'palettes.array' => 'Les palettes doivent être au bon format.',
            'palettes.min' => 'Vous devez ajouter au moins une palette.',

            'palettes.*.numero_palette.required' => 'Le numéro de palette est obligatoire.',
            'palettes.*.numero_palette.unique'   => 'Ce numéro de palette existe déjà dans cette campagne.',

            'palettes.*.colisage.required' => 'Le colisage est obligatoire.',
            'palettes.*.poids.required' => 'Le poids est obligatoire.',
            'palettes.*.poids.numeric' => 'Le poids doit être un nombre valide.',
        ];
    }
}
