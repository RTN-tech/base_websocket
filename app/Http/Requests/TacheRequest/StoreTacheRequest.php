<?php

namespace App\Http\Requests\TacheRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTacheRequest extends FormRequest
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
            'ptm_id' => ['required', 'exists:ptms,id'],
            'titre_tache' => ['required', 'string', 'max:255'],
            'description_tache' => ['nullable', 'string'],
            'date_debut_tache' => ['nullable', 'date'],
            'date_echeance' => ['nullable', 'date', 'after_or_equal:date_debut_tache'],
            'param_status_tache_id' => ['nullable', 'numeric', 'exists:param_status_taches,id'],
            'responsable_taches' => ['nullable', 'array'],
            'responsable_taches.*' => ['integer', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'ptm_id.required' => 'Le PTM est obligatoire.',
            'ptm_id.exists' => 'Le PTM sélectionné est invalide.',

            'titre_tache.required' => 'Le titre du tache est obligatoire.',
            'titre_tache.string' => 'Le titre du tache doit être une chaîne de caractères.',
            'titre_tache.max' => 'Le titre du tache ne doit pas dépasser 255 caractères.',

            'description_tache.string' => 'La description du tache doit être une chaîne de caractères.',

            'date_debut_tache.date' => 'La date de début du tache est invalide.',

            'date_echeance.date' => 'La date de fin du PTM est invalide.',
            'date_echeance.after_or_equal' => 'La date de fin du tache doit être postérieure ou égale à la date de début.',

            'param_status_tache_id.numeric' => 'Le statut du tâche est invalide.',
            'param_status_tache_id.exists' => 'Le statut sélectionné n’existe pas.',

            'responsable_taches.array' => 'Le champ responsable doit être une liste valide.',
            'responsable_taches.*.integer' => 'Chaque responsable sélectionné est invalide.',
            'responsable_taches.*.exists' => 'Un ou plusieurs responsables sélectionnés n’existent pas.',
        ];
    }
}
