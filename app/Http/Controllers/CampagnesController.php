<?php

namespace App\Http\Controllers;

use App\Helpers\ActionLogger;
use App\Models\Campagne;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CampagnesController extends Controller
{

    public function index(Request $request)
    {
        $recherche = $request->input('search', '');
        $data = Campagne::query()
            ->where('annee_campagne', 'LIKE', "%{$recherche}%")
            ->orderBy('annee_campagne', "desc")
            ->paginate(config('app.pagination.per_page'));

        return Inertia::render("Auth/Dossiers/Campagnes/Index",[
            "data" => $data,
            'filters' => [
                "search" => $recherche,
            ],
        ]);
    }

    public function store(Request $request)
    {
        ActionLogger::log('Campagne.store (attempt)', $request->user(), $request->all());

        $validatedData = $request->validate([
            'annee_campagne' => 'required|string|max:4',
            'date_debut_campagne' => 'required|date',
            'poid_garaba' => 'required|numeric|min:0',
            'nbre_caissette' => 'required|numeric|min:0',
            'poid_caissete_reception' => 'required|numeric|min:0',
            'poid_caissete_soufrage' => 'required|numeric|min:0',
            'poid_caissete_facturation' => 'required|numeric|min:0',
            'prix_en_vigueur' => 'required|numeric|min:0',
        ]);

        $exist = Campagne::where('annee_campagne', $validatedData['annee_campagne'])->first();
        if ($exist) {
            ActionLogger::log('Campagne.store (failed exists)', $request->user(), $validatedData);

            return back()->with('message.error', 'Campagne existe déjà.');
        }

        Campagne::create($validatedData);

        return back()->with('message.success', 'Campagne créée avec succès');
    }

    public function show(Campagne $campagne)
    {

    }

    public function update(Request $request, Campagne $campagne)
    {
        ActionLogger::log('Campagne.update (attempt)', $request->user(), [
            'campagne_id' => $campagne->id,
            'data' => $request->all()
        ]);

        $validatedData = $request->validate([
            'annee_campagne' => 'required|string|max:4',
            'date_debut_campagne' => 'required|date',
            'poid_garaba' => 'required|numeric|min:0',
            'nbre_caissette' => 'required|numeric|min:0',
            'poid_caissete_reception' => 'required|numeric|min:0',
            'poid_caissete_soufrage' => 'required|numeric|min:0',
            'poid_caissete_facturation' => 'required|numeric|min:0',
            'prix_en_vigueur' => 'required|numeric|min:0',
        ]);

        $campagne->update($validatedData);

        return back()->with('message.success', 'Campagne modifier avec succès');
    }

    public function selectDefaultCampagne(Request $request, Campagne $campagne)
    {
        ActionLogger::log('Campagne.selectDefault', $request->user(), [
            'campagne_id' => $campagne->id
        ]);

        $request->session()->put("current_campagne", $campagne);

        return back()->with('message.success', "Campagne $campagne->annee_campagne séléctioner");
    }

    public function setDefaultCampagne(Request $request, Campagne $campagne)
    {
        ActionLogger::log('Campagne.setDefault (attempt)', $request->user(), [
            'campagne_id' => $campagne->id
        ]);

        Campagne::all()->each(fn ($c) => $c->update(["active" => false]));
        $campagne->update(["active" => true]);

        return back()->with('message.success', "Campagne $campagne->annee_campagne séléctioner par defaut.");
    }

    public function destroy(Request $request, Campagne $campagne)
    {
        ActionLogger::log('Campagne.destroy', $request->user(), [
            'campagne_id' => $campagne->id
        ]);

        $campagne->delete();
        return back()->with('message.success', 'Campagne supprimer avec succès');
    }

}
