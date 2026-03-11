<?php

namespace App\Http\Controllers\GestionModules;

use App\Http\Controllers\Controller;
use App\Models\GestionModules\ModulePedagogique;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Redirect;

class GestionModulesController extends Controller
{
    /**
     * Affiche la liste des modules.
     */
    public function index()
    {
        $modules = ModulePedagogique::query()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('Auth/PlatformeMains/GestionModules/Index', [
            'modules' => $modules
        ]);
    }

    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        return Inertia::render('Auth/PlatformeMains/GestionModules/Create');
        // return Inertia::render('Auth/PlatformeMains/GestionModules/Partials/Create');
    }

    /**
     * Enregistre un nouveau module.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'niveau' => 'nullable|string|max:255',
            'seuil_reussite' => 'required|integer|min:0|max:100',
            'statut' => 'required|in:brouillon,en_revision,archive,publie,supprime',
        ]);

        ModulePedagogique::create($validated);

        return Redirect::route('gestion.plateforme.modules.index')
            ->with('success', 'Module créé avec succès.');
    }

    /**
     * Affiche un module spécifique (et ses leçons).
     */
    public function show($id)
    {
        $module = ModulePedagogique::with([
            'lecons.ressources',
            'quizzes.questions.reponseAttendues'
        ])->findOrFail($id);

        return Inertia::render('Auth/PlatformeMains/GestionModules/Show', [
            'module' => $module
        ]);
    }

    /**
     * Affiche le formulaire d'édition.
     */
    public function edit($id)
    {
        $module = ModulePedagogique::findOrFail($id);

        return Inertia::render('Auth/PlatformeMains/GestionModules/Edit', [
            'module' => $module
        ]);
    }

    /**
     * Met à jour un module.
     */
    public function update(Request $request, $id)
    {
        $module = ModulePedagogique::findOrFail($id);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'niveau' => 'nullable|string|max:255',
            'seuil_reussite' => 'required|integer|min:0|max:100',
            'statut' => 'required|in:brouillon,en_revision,archive,publie,supprime',
        ]);

        $module->update($validated);

        return Redirect::route('gestion.plateforme.modules.index')
            ->with('success', 'Module mis à jour avec succès.');
    }

    /**
     * Supprime un module (SoftDelete).
     */
    public function destroy($id)
    {
        $module = ModulePedagogique::findOrFail($id);
        $module->delete();

        return Redirect::back()->with('success', 'Module supprimé avec succès.');
    }
}
