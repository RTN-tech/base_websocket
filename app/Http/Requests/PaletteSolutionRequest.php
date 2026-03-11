<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaletteSolutionRequest extends FormRequest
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
    public function rules()
    {
        $palette = $this->route('palette');
        $uniqueRule = 'unique:palettes,numero_palette';

        if ($palette) {
            $uniqueRule .= ',' . $palette->id;
        }

        return [
            'id' => ['nullable', 'integer'],

            'soufrage_id' => ['nullable', 'integer', 'exists:soufrages,id'],

            'fair_trade' => ['required', 'string'], // sélection colisage
            'faire_trade_type' => ['required', 'in:0,1'], // 0 = GG, 1 = FT

            // --- TABLEAU DES PALETTES ---
            'palettes' => ['required', 'array', 'min:1'],

            'palettes.*.numero_palette' => ['required', 'string', 'max:100', 'distinct', $uniqueRule],
            'palettes.*.nombre_cartons' => ['nullable', 'integer', 'min:0'],

            'palettes.*.numero_table' => ['required', 'string',],

            'palettes.*.date_enregistrement' => ['required', 'date'],

            'palettes.*.codetracabilite_id' => ['nullable', 'array'],
            'palettes.*.codetracabilite_id.*' => ['integer', 'exists:codetracabilites,id'],
        ];
    }

    public function messages()
    {
        return [

            'fair_trade.required' => 'Le colisage est obligatoire.',
            'faire_trade_type.required' => 'Veuillez sélectionner Fair Trade ou Global GAP.',

            'palettes.required' => 'Au moins une palette doit être ajoutée.',
            'palettes.array' => 'Format des palettes invalide.',

            'palettes.*.numero_palette.required' => 'Le numéro de palette est obligatoire.',
            'palettes.*.numero_table.required' => 'La table est obligatoire.',
            'palettes.*.date_enregistrement.required' => 'La date d\'enregistrement est obligatoire.',

            'palettes.*.codetracabilite_id.*.exists' => 'Un code de traçabilité sélectionné est invalide.',
        ];
    }
}
