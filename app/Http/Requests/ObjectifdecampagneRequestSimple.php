<?php

namespace App\Http\Requests;

use App\Models\Objectifdecampagne;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ObjectifdecampagneRequestSimple extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_palette' => ['required', 'integer', 'min:1'],
            'carton2kg'      => ['required', 'integer', 'min:1'],
            'carton5kg'      => ['required', 'integer', 'min:1'],
            'description'    => ['nullable', 'string'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $totalCartons = $this->carton2kg + $this->carton5kg;

            if ($totalCartons > $this->nombre_palette) {
                $validator->errors()->add(
                    'nombre_palette',
                    'Le total des cartons (2kg + 5kg) ne doit pas dépasser le nombre de palettes.'
                );
            }
        });
    }

}
