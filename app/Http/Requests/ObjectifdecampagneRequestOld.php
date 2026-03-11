<?php

namespace App\Http\Requests;

use App\Models\Objectifdecampagne;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ObjectifdecampagneRequestOld extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_palette' => 'required|integer|min:1',
            'description' => 'nullable|string',

            // colisages
            'colisages' => 'required|array|min:1',
            'colisages.*.id' => 'required|exists:fair_trades,id',
            'colisages.*.nombre_palette' => 'required|integer|min:0',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $data = $validator->getData();
                $campagneId = $this->current_campagne?->id;

                if (! $campagneId) {
                    $validator->errors()->add('campagne_id', 'Aucune campagne active trouvée.');

                    return;
                }

                // Vérifier qu’il n’existe PAS déjà un objectif pour cette campagne
                $objectifCampagne = Objectifdecampagne::where('campagne_id', $campagneId)->first();

                if ($this->isMethod('POST') && $objectifCampagne) {
                    $validator->errors()->add(
                        'campagne_id',
                        'Un objectif existe déjà pour cette campagne. Impossible d’en créer un second.'
                    );

                    return;
                }

                // Si UPDATE, on accepte l’objectif existant
                if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
                    $objectifCampagne = Objectifdecampagne::find($this->route('objectifdecampagne'));
                }

                if (! $objectifCampagne && ! $this->isMethod('POST')) {
                    $validator->errors()->add('campagne_id', 'Objectif introuvable pour cette campagne.');

                    return;
                }

                // TOTAL objectif demandé
                $objectifTotal = (int) ($data['nombre_palette'] ?? 0);

                // SOMME palette clients
                $totalClients = collect($data['colisages'] ?? [])
                    ->sum(fn ($c) => (int) ($c['nombre_palette'] ?? 0));

                if ($totalClients > $objectifTotal) {
                    $validator->errors()->add(
                        'colisages',
                        "La somme des palettes colisages ($totalClients) dépasse l’objectif global ($objectifTotal)."
                    );
                }
            },
        ];
    }
}
