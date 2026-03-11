<?php

namespace App\Http\Requests\Agenda;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAgendaRequest extends FormRequest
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
        $agendaId = $this->route('agendate_personnel');
        return [
            'titre' => [
                'required',
                'string',
                Rule::unique('agendas')
                    ->ignore($agendaId)
                    ->whereNull('deleted_at'),
            ],
            'description' => 'nullable|string',
            'bg_color' => 'nullable|string',
            'date_debut_agenda' => 'required|date',
            'date_fin_agenda' => 'date|after_or_equal:date_debut_agenda',
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre de l\'agenda est obligatoire.',
            'titre.string'   => 'Le titre doit être une chaîne de caractères.',
            'titre.unique'   => 'Ce titre d\'agenda existe déjà.',

            'date_debut_agenda.required' => 'La date de début est obligatoire.',
            'date_debut_agenda.date'     => 'Le format de la date de début est invalide.',

            'date_fin_agenda.date'           => 'Le format de la date de fin est invalide.',
            'date_fin_agenda.after_or_equal' => 'La date de fin doit être égale ou postérieure à la date de début.',

            'description.string' => 'La description doit être du texte.',
            'bg_color.string'    => 'La couleur doit être une chaîne de caractères.',
        ];
    }
}
