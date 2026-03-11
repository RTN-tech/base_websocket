<?php

namespace App\Http\Requests\PtbaRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePtbaRequest extends FormRequest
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
            'nom_ptba' => [
                'required',
                'string',
                Rule::unique('ptbas')->whereNull('deleted_at'),
            ],
            'code_ptba' => [
                'required',
                'string',
                Rule::unique('ptbas')->whereNull('deleted_at'),
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'annee' => [
                'required',
                'string',
            ],
            'budget_previsionnel' => [
                'nullable',
                'numeric',
            ],
            'statut' => [
                'nullable',
                'string',
            ],
        ];
    }
}
