<?php

namespace App\Http\Controllers\GestionModules;

use App\Http\Controllers\Controller;
use App\Models\GestionModules\Lecon;
use App\Models\GestionModules\ModulePedagogique;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;

class LeconController extends Controller
{

    /**
     * Affiche la liste des leçons.
     */
    public function index()
    {
        $lecons = Lecon::with('modulePedagogique')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('Auth/PlatformeMains/GestionLecons/Index', [
            'lecons' => $lecons
        ]);
    }

    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        $modules = ModulePedagogique::select('id', 'titre')->get();

        return Inertia::render('Auth/PlatformeMains/GestionLecons/Create', [
            'modules' => $modules
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'module_pedagogique_id' => 'required|exists:module_pedagogiques,id',
            'lessons' => 'required|array|min:1',
            'lessons.*.titre' => 'required|string|max:255',
            'lessons.*.type' => 'required|in:standard,interactif,evaluation',
            'lessons.*.obligatoire' => 'boolean',
            'lessons.*.description' => 'required|string',
            'lessons.*.ordre' => 'required|integer',
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['lessons'] as $lessonData) {
                Lecon::create([
                    'module_pedagogique_id' => $validated['module_pedagogique_id'],
                    'titre' => $lessonData['titre'],
                    'type' => $lessonData['type'],
                    'obligatoire' => $lessonData['obligatoire'] ?? false,
                    'description' => $lessonData['description'],
                    'ordre' => $lessonData['ordre'],
                ]);
            }
        });

        return Redirect::route('gestion.plateforme.lecons.index')
            ->with('success', count($validated['lessons']) . ' leçon(s) ajoutée(s) avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $lecon = Lecon::with(['ressources', 'modulePedagogique'])->findOrFail($id);
        
        return Inertia::render('Auth/PlatformeMains/GestionLecons/Show', [
            'lecon' => $lecon
        ]);
    }

    /**
     * Affiche le formulaire d'édition.
     */
    public function edit($id)
    {
        // On récupère la leçon ciblée pour identifier le module
        $targetLecon = Lecon::findOrFail($id);
        
        // On récupère toutes les leçons du même module pour édition groupée
        $lecons = Lecon::where('module_pedagogique_id', $targetLecon->module_pedagogique_id)
            ->orderBy('ordre')
            ->get();

        $modules = ModulePedagogique::select('id', 'titre')->get();

        return Inertia::render('Auth/PlatformeMains/GestionLecons/Edit', [
            'current_lecon_id' => $id,
            'module_pedagogique_id' => $targetLecon->module_pedagogique_id,
            'lecons' => $lecons,
            'modules' => $modules
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validation pour mise à jour groupée
        $validated = $request->validate([
            'module_pedagogique_id' => 'required|exists:module_pedagogiques,id',
            'lessons' => 'required|array|min:1',
            'lessons.*.id' => 'nullable|exists:lecons,id',
            'lessons.*.titre' => 'required|string|max:255',
            'lessons.*.type' => 'required|in:standard,interactif,evaluation',
            'lessons.*.obligatoire' => 'boolean',
            'lessons.*.description' => 'required|string',
            'lessons.*.ordre' => 'required|integer',
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['lessons'] as $lessonData) {
                if (!empty($lessonData['id'])) {
                    // Mise à jour
                    $lecon = Lecon::find($lessonData['id']);
                    if ($lecon) {
                        $lecon->update([
                            'module_pedagogique_id' => $validated['module_pedagogique_id'],
                            'titre' => $lessonData['titre'],
                            'type' => $lessonData['type'],
                            'obligatoire' => $lessonData['obligatoire'] ?? false,
                            'description' => $lessonData['description'],
                            'ordre' => $lessonData['ordre'],
                        ]);
                    }
                } else {
                    // Création (nouvelle leçon ajoutée lors de l'édition)
                    Lecon::create([
                        'module_pedagogique_id' => $validated['module_pedagogique_id'],
                        'titre' => $lessonData['titre'],
                        'type' => $lessonData['type'],
                        'obligatoire' => $lessonData['obligatoire'] ?? false,
                        'description' => $lessonData['description'],
                        'ordre' => $lessonData['ordre'],
                    ]);
                }
            }
        });

        return Redirect::route('gestion.plateforme.lecons.index')
            ->with('success', 'Leçons mises à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $lecon = Lecon::findOrFail($id);
        $lecon->delete();

        return Redirect::back()
            ->with('success', 'Leçon supprimée avec succès.');
    }
}