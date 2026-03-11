<?php

namespace App\Http\Requests\PtbaRequest;


use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePtbaRequest extends FormRequest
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
        $ptba = $this->route('gestion_projet');
        return [
            'nom_ptba' => [
                'required',
                'string',
                Rule::unique('ptbas')
                    ->ignore($ptba->id)
                    ->whereNull('deleted_at'),
            ],
            'code_ptba' => [
                'required',
                'string',
                Rule::unique('ptbas')->ignore($ptba->id)
                    ->whereNull('deleted_at'),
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
