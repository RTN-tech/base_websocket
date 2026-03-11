<?php

namespace App\Http\Requests\PtmRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePtmRequest extends FormRequest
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
            'ptt_id' => ['required', 'exists:ptts,id'],
            'titre_ptm' => ['required', 'string', 'max:255'],
            'description_ptm' => ['nullable', 'string'],
            'date_debut_ptm' => ['nullable', 'date'],
            'date_fin_ptm' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'statut_ptm' => ['nullable', 'string'],
            'responsable_ptm_id' => ['nullable', 'array',],
            'responsable_ptm_id.*' => ['integer', 'exists:users,id',],
        ];
    }

    public function messages(): array
    {
        return [
            'ptt_id.required' => 'Le PTT est obligatoire.',
            'ptt_id.exists' => 'Le PTT sélectionné est invalide.',

            'titre_ptm.required' => 'Le titre du PTM est obligatoire.',
            'titre_ptm.string' => 'Le titre du PTM doit être une chaîne de caractères.',
            'titre_ptm.max' => 'Le titre du PTM ne doit pas dépasser 255 caractères.',

            'description_ptm.string' => 'La description du PTM doit être une chaîne de caractères.',

            'date_debut_ptm.date' => 'La date de début du PTM est invalide.',

            'date_fin_ptm.date' => 'La date de fin du PTM est invalide.',
            'date_fin_ptm.after_or_equal' => 'La date de fin du PTM doit être postérieure ou égale à la date de début.',

            'statut_ptm.string' => 'Le statut du PTM est invalide.',

            'responsable_ptm_id.array' => 'Le champ responsable doit être une liste valide.',
            'responsable_ptm_id.*.integer' => 'Chaque responsable sélectionné est invalide.',
            'responsable_ptm_id.*.exists' => 'Un ou plusieurs responsables sélectionnés n’existent pas.',
        ];
    }
}