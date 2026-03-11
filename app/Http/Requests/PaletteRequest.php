<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaletteRequest extends FormRequest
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
            'date_enregistrement' => 'nullable|date',
            'soufrage_id' => 'required|exists:soufrages,id',
            'fair_trade' => 'required|exists:faire_trades,name',
            'faire_trade_type' => 'required|integer|in:0,1',
            'palettes' => 'required|array|min:1',
            'palettes.*.numero_palette' => 'required|string',
            'palettes.*.nombre_cartons' => 'required|numeric|min:1',
            'palettes.*.numero_table' => 'nullable|string',
            'palettes.*.codetracabilite_id' => 'nullable|array',
            'palettes.*.codetracabilite_id.*' => 'exists:codetracabilites,id',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date_enregistrement.date' => 'Le champ date d\'enregistrement doit être une date valide.',
            
            'soufrage_id.required' => 'Le champ soufrage est obligatoire.',
            'soufrage_id.exists' => 'Le soufrage sélectionné n\'existe pas.',
            
            'fair_trade.required' => 'Le champ colisage est obligatoire.',
            'fair_trade.exists' => 'Le colisage sélectionné n\'existe pas.',
            
            'faire_trade_type.required' => 'Le champ type est obligatoire.',
            'faire_trade_type.integer' => 'Le champ type doit être un entier.',
            'faire_trade_type.in' => 'Le champ type doit être 0 ou 1.',

            'palettes.required' => 'Au moins une palette est requise.',
            'palettes.array' => 'Les palettes doivent être un tableau.',
            'palettes.min' => 'Au moins une palette est requise.',
            
            'palettes.*.numero_palette.required' => 'Le numéro de palette est obligatoire.',
            'palettes.*.numero_palette.string' => 'Le numéro de palette doit être une chaîne.',
            
            'palettes.*.nombre_cartons.required' => 'Le nombre de cartons est obligatoire.',
            'palettes.*.nombre_cartons.numeric' => 'Le nombre de cartons doit être un nombre.',
            'palettes.*.nombre_cartons.min' => 'Le nombre de cartons doit être au moins 1.',
            
            'palettes.*.numero_table.string' => 'Le numéro de table doit être une chaîne.',
            
            'palettes.*.codetracabilite_id.array' => 'Les codes de traçabilité doivent être un tableau.',
            'palettes.*.codetracabilite_id.*.exists' => 'Un ou plusieurs codes de traçabilité sont invalides.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'date_enregistrement' => 'date d\'enregistrement',
            'soufrage_id' => 'soufrage',
            'fair_trade' => 'colisage',
            'faire_trade_type' => 'type',
            'palettes' => 'palettes',
            'palettes.*.numero_palette' => 'numéro de palette',
            'palettes.*.nombre_cartons' => 'nombre de cartons',
        ];
    }

   
}
