<?php

namespace App\Http\Requests\JalonRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJalonRequest extends FormRequest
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
            'ptt_id' => ['required', 'integer', 'exists:ptts,id'],
            'jalons' => ['required', 'array', 'min:1'],
            'jalons.*.date_jalons' => ['required', 'date'],
            'jalons.*.nom_jalons' => ['required', 'string', 'max:255'],
            'jalons.*.id' => ['nullable', 'integer', 'exists:jalons,id'],
            'jalons.*.status_jalons' => [
                'required',
                Rule::in(['en_attente', 'en_cours', 'termine'])
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'ptt_id.required' => 'Le PTT est obligatoire.',
            'ptt_id.exists' => 'Le PTT sélectionné est invalide.',
            'jalons.required' => 'Au moins un jalon doit être ajouté.',
            'jalons.*.date_jalons.required' => 'La date du jalon est obligatoire.',
            'jalons.*.nom_jalon.required' => 'Le titre du jalon est obligatoire.',
            'jalons.*.status_jalons.in' => 'Le statut du jalon est invalide.',
        ];
    }
}
