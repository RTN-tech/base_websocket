<?php

namespace App\Http\Controllers\GestionModules;

use App\Http\Controllers\Controller;
use App\Models\GestionModules\ModulePedagogique;
use App\Models\GestionModules\Quizze;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;

class QuizzController extends Controller
{

    /**
     * Affiche la liste des quizz.
     */
    public function index()
    {
        $quizz = Quizze::with('modulePedagogique')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('Auth/PlatformeMains/GestionQuizz/Index', [
            'quizz' => $quizz
        ]);
    }

    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        $modules = ModulePedagogique::select('id', 'titre')->get();

        return Inertia::render('Auth/PlatformeMains/GestionQuizz/Create', [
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
            'titre' => 'required|string|max:255',
            'type' => 'required|in:standard,interactif,evaluation',
            'obligatoire' => 'boolean',
            'description' => 'nullable|string',
            'seuil_reussite' => 'required|integer|min:0|max:100',
            'duree_limite' => 'nullable|integer|min:0',
            'tentative_max' => 'required|integer|min:1',
            'ordre' => 'required|integer',
            'questions' => 'nullable|array',
            'questions.*.enonce' => 'required|string',
            'questions.*.type' => 'required|string', // validate enum if needed
            'questions.*.explication' => 'nullable|string',
            'questions.*.reponses' => 'nullable|array',
            'questions.*.reponses.*.valeur' => 'required|string',
            'questions.*.reponses.*.est_correcte' => 'boolean',
        ]);

        DB::transaction(function () use ($validated) {
            // 1. Création du Quiz
            $quiz = Quizze::create([
                'module_pedagogique_id' => $validated['module_pedagogique_id'],
                'titre' => $validated['titre'],
                'type' => $validated['type'],
                'obligatoire' => $validated['obligatoire'] ?? false,
                'description' => $validated['description'],
                'seuil_reussite' => $validated['seuil_reussite'],
                'duree_limite' => $validated['duree_limite'] ?? null,
                'tentative_max' => $validated['tentative_max'],
                'ordre' => $validated['ordre'],
            ]);

            // 2. Création des Questions et Réponses
            if (!empty($validated['questions'])) {
                foreach ($validated['questions'] as $index => $qData) {
                    $question = $quiz->questions()->create([
                        'enonce' => $qData['enonce'],
                        'type' => $qData['type'] ?? 'choix_unique',
                        'explication' => $qData['explication'] ?? null,
                        'ordre' => $index + 1,
                    ]);

                    if (!empty($qData['reponses'])) {
                        foreach ($qData['reponses'] as $rData) {
                            $question->reponseAttendues()->create([
                                'valeur' => $rData['valeur'],
                                'est_correcte' => $rData['est_correcte'] ?? false,
                            ]);
                        }
                    }
                }
            }
        });

        return Redirect::route('gestion.plateforme.quizz.index')
            ->with('success', 'Quizz et questions ajoutés avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $quizz = Quizze::with(['questions.reponseAttendues', 'modulePedagogique'])->findOrFail($id);
        
        return Inertia::render('Auth/PlatformeMains/GestionQuizz/Show', [
            'quizz' => $quizz
        ]);
    }

    public function listeQuizz()
    {
        $quizz = Quizze::with('modulePedagogique')->get();
        
        return Inertia::render('Auth/PlatformeMains/GestionQuizz/ListeQuizz', [
            'quizz' => $quizz
        ]);
    }

    /**
     * Affiche le formulaire d'édition.
     */
    public function edit($id)
    {
        $quizz = Quizze::with(['questions.reponseAttendues'])->findOrFail($id);
        $modules = ModulePedagogique::select('id', 'titre')->get();

        return Inertia::render('Auth/PlatformeMains/GestionQuizz/Edit', [
            'quizz' => $quizz,
            'modules' => $modules
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $quizz = Quizze::findOrFail($id);

        $validated = $request->validate([
            'module_pedagogique_id' => 'required|exists:module_pedagogiques,id',
            'titre' => 'required|string|max:255',
            'type' => 'required|in:standard,interactif,evaluation',
            'obligatoire' => 'boolean',
            'description' => 'nullable|string',
            'seuil_reussite' => 'required|integer|min:0|max:100',
            'duree_limite' => 'nullable|integer|min:0',
            'tentative_max' => 'required|integer|min:1',
            'ordre' => 'required|integer',
            'questions' => 'nullable|array',
            'questions.*.id' => 'nullable|integer|exists:questions,id',
            'questions.*.enonce' => 'required|string',
            'questions.*.type' => 'required|string',
            'questions.*.explication' => 'nullable|string',
            'questions.*.reponses' => 'nullable|array',
            'questions.*.reponses.*.id' => 'nullable|integer|exists:reponse_attendues,id',
            'questions.*.reponses.*.valeur' => 'required|string',
            'questions.*.reponses.*.est_correcte' => 'boolean',
        ]);

        DB::transaction(function () use ($quizz, $validated) {
            // 1. Update Quiz
            $quizz->update([
                'module_pedagogique_id' => $validated['module_pedagogique_id'],
                'titre' => $validated['titre'],
                'type' => $validated['type'],
                'obligatoire' => $validated['obligatoire'] ?? false,
                'description' => $validated['description'],
                'seuil_reussite' => $validated['seuil_reussite'],
                'duree_limite' => $validated['duree_limite'] ?? null,
                'tentative_max' => $validated['tentative_max'],
                'ordre' => $validated['ordre'],
            ]);

            // 2. Sync Questions
            $submittedQuestionIds = [];
            if (!empty($validated['questions'])) {
                foreach ($validated['questions'] as $index => $qData) {
                    $question = null;
                    if (isset($qData['id'])) {
                        $question = $quizz->questions()->find($qData['id']);
                        if($question) {
                            $question->update([
                                'enonce' => $qData['enonce'],
                                'type' => $qData['type'],
                                'explication' => $qData['explication'] ?? null,
                                'ordre' => $index + 1,
                            ]);
                        }
                    } else {
                        $question = $quizz->questions()->create([
                            'enonce' => $qData['enonce'],
                            'type' => $qData['type'],
                            'explication' => $qData['explication'] ?? null,
                            'ordre' => $index + 1,
                        ]);
                    }
                    
                    if($question) {
                        $submittedQuestionIds[] = $question->id;

                        // Sync Answers
                        $submittedAnswerIds = [];
                        if (!empty($qData['reponses'])) {
                            foreach ($qData['reponses'] as $rData) {
                                $answer = null;
                                if (isset($rData['id'])) {
                                    $answer = $question->reponseAttendues()->find($rData['id']);
                                    if ($answer) {
                                        $answer->update([
                                            'valeur' => $rData['valeur'],
                                            'est_correcte' => $rData['est_correcte'] ?? false,
                                        ]);
                                    }
                                } else {
                                    $answer = $question->reponseAttendues()->create([
                                        'valeur' => $rData['valeur'],
                                        'est_correcte' => $rData['est_correcte'] ?? false,
                                    ]);
                                }

                                if ($answer) {
                                    $submittedAnswerIds[] = $answer->id;
                                }
                            }
                        }
                        // Delete removed answers
                        $question->reponseAttendues()->whereNotIn('id', $submittedAnswerIds)->delete();
                    }
                }
            }
            // Delete removed questions
            $quizz->questions()->whereNotIn('id', $submittedQuestionIds)->delete();
        });

        return Redirect::route('gestion.plateforme.quizz.index')
            ->with('success', 'Quizz mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $quizz = Quizze::findOrFail($id);
        $quizz->delete();

        return Redirect::route('gestion.plateforme.quizz.index')
            ->with('success', 'Quizz supprimé avec succès.');
    }
}
