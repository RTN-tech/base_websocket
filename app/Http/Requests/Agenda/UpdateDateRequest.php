<?php

namespace App\Http\Requests\Agenda;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // à changer si tu veux vérifier les permissions
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'date_debut_agenda' => 'required|date',
            'date_fin_agenda' => 'date|after_or_equal:date_debut_agenda',
        ];
    }

    public function messages(): array
    {
        return [
            'date_debut_agenda.required' => 'La date de début est obligatoire.',
            'date_debut_agenda.date'     => 'Le format de la date de début est invalide.',

            'date_fin_agenda.date'           => 'Le format de la date de fin est invalide.',
            'date_fin_agenda.after_or_equal' => 'La date de fin doit être égale ou postérieure à la date de début.',
        ];
    }
}
