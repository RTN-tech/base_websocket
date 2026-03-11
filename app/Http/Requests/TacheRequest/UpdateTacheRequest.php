<?php

namespace App\Http\Requests\TacheRequest;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTacheRequest extends FormRequest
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
        return [
            'ptm_id' => ['sometimes', 'exists:ptms,id'],

            'titre_tache' => ['sometimes', 'required', 'string', 'max:255'],

            'description_tache' => ['sometimes', 'nullable', 'string'],

            'date_debut_tache' => ['sometimes', 'nullable', 'date'],

            'date_echeance' => [
                'sometimes',
                'nullable',
                'date',
                'after_or_equal:date_debut_tache'
            ],

            'statut_tache' => ['sometimes', 'nullable', 'string'],

            'responsable_taches' => ['sometimes', 'nullable', 'array'],
            'responsable_taches.*' => ['integer', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'ptm_id.exists' => 'Le PTM sélectionné est invalide.',

            'titre_tache.required' => 'Le titre du PTM est obligatoire.',
            'titre_tache.string' => 'Le titre du PTM doit être une chaîne de caractères.',
            'titre_tache.max' => 'Le titre du PTM ne doit pas dépasser 255 caractères.',

            'description_tache.string' => 'La description du PTM doit être une chaîne de caractères.',

            'date_debut_tache.date' => 'La date de début du PTM est invalide.',

            'date_echeance.date' => 'La date de fin du PTM est invalide.',
            'date_echeance.after_or_equal' =>
                'La date de fin du PTM doit être postérieure ou égale à la date de début.',

            'statut_tache.string' => 'Le statut du PTM est invalide.',

            'responsable_taches.array' =>
                'Le champ responsable doit être une liste valide.',
            'responsable_taches.*.integer' =>
                'Chaque responsable sélectionné est invalide.',
            'responsable_taches.*.exists' =>
                'Un ou plusieurs responsables sélectionnés n’existent pas.',
        ];
    }
}
