<?php

namespace App\Http\Requests\PttRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePttRequest extends FormRequest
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
            'code_ptt' => [
                'required',
                'string',
                Rule::unique('ptts')->whereNull('deleted_at'),
            ],
            'ptba_id' => [
                'required',
                'integer',
            ],
            'date_debut' => [
                'required',
                'date',

            ],
            'date_fin' => [
                'required',
                'date',
            ],
            'responsable_ids' => [
                'nullable',
                'array',
            ],
            'responsable_ids.*' => [
                'integer',
                'exists:users,id',
            ],
            'budget_alloue' => [
                'nullable',
                'numeric',
            ],
            'resultat_attendu' => [
                'nullable',
                'string'
            ],
            'objectif_ptt' => [
                'nullable',
                'string'
            ],
            'indicateur' => [
                'nullable',
                'string'
            ],
            'activite_cle' => [
                'nullable',
                'string'
            ]
        ];
    }
}