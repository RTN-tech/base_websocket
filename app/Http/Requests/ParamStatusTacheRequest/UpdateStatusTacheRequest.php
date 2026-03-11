<?php

namespace App\Http\Requests\ParamStatusTacheRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStatusTacheRequest extends FormRequest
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
        $statusId = $this->route('paramstatustache');
        return [
            'libelle' => [
                'required',
                'string',
                Rule::unique('param_status_taches')
                    ->ignore($statusId)
                    ->whereNull('deleted_at'),
            ],
            'couleur' => [
                'nullable',
                'string',
            ],
        ];
    }
}
