<?php

namespace App\Http\Requests;

use App\Models\Objectifdecampagne;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ObjectifdecampagneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_palette' => ['required', 'integer', 'min:1'],
            'carton2kg'      => ['required', 'integer', 'min:0'],
            'carton5kg'      => ['required', 'integer', 'min:0'],
            'description'    => ['nullable', 'string'],
            'types_expedition' => ['required', 'array', 'min:1'],
            'types_expedition.*.libelle' => ['required', 'string', 'max:255'],
            'types_expedition.*.empotages' => ['required', 'array', 'min:1'],
            'types_expedition.*.empotages.*.libelle' => ['required', 'string', 'max:255'],
            'types_expedition.*.empotages.*.clients' => ['required', 'array', 'min:1'],
            'types_expedition.*.empotages.*.clients.*.id' => ['required', 'exists:clients,id'],
            'types_expedition.*.empotages.*.clients.*.carton2kg' => ['required', 'integer', 'min:0'],
            'types_expedition.*.empotages.*.clients.*.carton5kg' => ['required', 'integer', 'min:0'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Valider que le total des cartons ne dépasse pas l'objectif
            $total2kg = 0;
            $total5kg = 0;

            if ($this->has('types_expedition') && is_array($this->types_expedition)) {
                foreach ($this->types_expedition as $type) {
                    if (isset($type['empotages']) && is_array($type['empotages'])) {
                        foreach ($type['empotages'] as $empotage) {
                            if (isset($empotage['clients']) && is_array($empotage['clients'])) {
                                foreach ($empotage['clients'] as $client) {
                                    $total2kg += intval($client['carton2kg'] ?? 0);
                                    $total5kg += intval($client['carton5kg'] ?? 0);
                                }
                            }
                        }
                    }
                }
            }

            if ($total2kg > $this->carton2kg) {
                $validator->errors()->add(
                    'types_expedition',
                    "Le total des cartons 2kg distribués ({$total2kg}) ne doit pas dépasser l'objectif ({$this->carton2kg})."
                );
            }

            if ($total5kg > $this->carton5kg) {
                $validator->errors()->add(
                    'types_expedition',
                    "Le total des cartons 5kg distribués ({$total5kg}) ne doit pas dépasser l'objectif ({$this->carton5kg})."
                );
            }
        });
    }

}
