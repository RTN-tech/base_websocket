<?php

namespace App\Http\Controllers\GestionModules;

use App\Http\Controllers\Controller;
use App\Models\GestionModules\Parcour;
use App\Models\GestionModules\TypeParcour;
use App\Models\GestionModules\ModulePedagogique;
use App\Models\GestionModules\Progression;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;

class ParcourController extends Controller
{
    public function index()
    {
        $parcours = Parcour::with('typeParcour')->orderBy('created_at', 'desc')->paginate(10);
        $typesParcours = TypeParcour::orderBy('created_at', 'desc')->get();

        return Inertia::render('Auth/PlatformeMains/GestionParcours/Index', [
            'parcours' => $parcours,
            'typesParcours' => $typesParcours
        ]);
    }

    public function create()
    {
        return Inertia::render('Auth/PlatformeMains/GestionParcours/Create', [
            'types' => TypeParcour::all(),
            'modules' => ModulePedagogique::select('id', 'titre')->get() // Pour sélection
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type_parcours_id' => 'required|exists:types_parcours,id',
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'modules' => 'nullable|array', // IDs des modules
            'modules.*' => 'exists:module_pedagogiques,id',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('parcours', 'public');
            $validated['photo'] = $path;
        }

        $parcour = Parcour::create($validated);

        if ($request->has('modules')) {
            // Attache les modules avec un ordre initial séquentiel
            $syncData = [];
            foreach ($request->modules as $index => $moduleId) {
                $syncData[$moduleId] = ['ordre' => $index + 1];
            }
            $parcour->modules()->sync($syncData);
        }

        return Redirect::route('gestion.plateforme.parcours.index')->with('success', 'Parcours créé avec succès.');
    }

    public function show($id)
    {
        $parcour = Parcour::with([
            'typeParcour',
            'modules' => function ($query) {
                $query->with([
                    'lecons' => function ($q) {
                        $q->with('ressources')->orderBy('ordre');
                    },
                    'quizzes' => function ($q) {
                        $q->with([
                            'questions' => function ($qq) {
                                $qq->with('reponseAttendues')->orderBy('ordre');
                            }
                        ])->orderBy('ordre');
                    }
                ])->orderBy('module_parcours.ordre');
            }
        ])->findOrFail($id);

        return Inertia::render('Auth/PlatformeMains/GestionParcours/Show', [
            'parcour' => $parcour
        ]);
    }


    public function listeParcours()
    {
        $typesParcours = TypeParcour::withCount('parcours')->get();

        $parcour = Parcour::with(['typeParcour', 'modules.lecons'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('Auth/PlatformeMains/GestionParcours/ListeParcours', [
            'parcour' => $parcour,
            'typesParcours' => $typesParcours
        ]);
    }

    public function inscriptionParcours(Request $request)
    {
        $parcoursId = $request->query('parcours_id');
        
        $parcours = Parcour::with('typeParcour')->get();
        $users = \App\Models\User::select('id', 'nom', 'email', 'photo')->get();

        return Inertia::render('Auth/PlatformeMains/GestionParcours/InscriptionParcours', [
            'parcours' => $parcours,
            'users' => $users,
            'selectedParcoursId' => $parcoursId ? (int)$parcoursId : null
        ]);
    }

    public function storeInscription(Request $request)
    {
        $validated = $request->validate([
            'parcours_id' => 'required|exists:parcours,id',
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        foreach ($validated['user_ids'] as $userId) {
            \App\Models\GestionModules\InscriptionParcour::updateOrCreate(
                [
                    'user_id' => $userId,
                    'parcours_id' => $validated['parcours_id'],
                ],
                [
                    'mode_inscription' => \App\Models\GestionModules\InscriptionParcour::MODE_ENCADRANT,
                    'statut' => \App\Models\GestionModules\InscriptionParcour::STATUT_EN_COURS,
                    'date_debut' => now(),
                ]
            );
        }

        return Redirect::back()->with('message.success', 'Inscription(s) effectuée(s) avec succès.');
    }

    public function etudeParcours($id)
    {
        $user = auth()->user();

        $parcour = Parcour::with([
            'typeParcour',
            'modules' => function ($query) use ($id, $user) { // Ajouter $user ici
                $query->orderBy('module_parcours.ordre')
                    ->with([
                        'lecons' => function ($q) use ($id, $user) {
                            $q->with(['ressources', 'progression' => function($pq) use ($id, $user) {
                                $pq->where('parcour_id', $id)->where('user_id', $user->id);
                            }])->orderBy('ordre');
                        },
                        'quizzes' => function ($q) use ($id, $user) {
                            $q->with([
                                'questions' => function ($qq) {
                                    $qq->with('reponseAttendues')->orderBy('ordre');
                                },
                                'tentatives' => function ($qt) use ($user) {
                                    $qt->where('user_id', $user->id)->orderBy('score', 'desc');
                                },
                                'progression' => function($pq) use ($id, $user) {
                                    $pq->where('parcour_id', $id)->where('user_id', $user->id);
                                }
                            ])->orderBy('ordre');
                        }
                    ]);
            }
        ])->findOrFail($id);

        // Pre-calculate unlocked status for each module
        $modules = $parcour->modules;
        $unlockedCount = 0;
        $lastUncompletedStepUniqueId = null;

        // Flatten all steps to find the last uncompleted one
        $allSteps = [];
        foreach ($modules as $mod) {
            // Add Lessons
            if ($mod->lecons) {
                foreach ($mod->lecons as $lesson) {
                    $uid = "{$mod->id}_lesson_{$lesson->id}";
                    $isCompleted = $lesson->progression && $lesson->progression->est_terminee;
                    $allSteps[] = [
                        'uniqueId' => $uid,
                        'isCompleted' => $isCompleted,
                        'moduleId' => $mod->id,
                        'isUnlocked' => false, // will be calculated later
                    ];
                }
            }

            // Add Quizzes
            if ($mod->quizzes) {
                foreach ($mod->quizzes as $quiz) {
                    $uid = "{$mod->id}_quiz_{$quiz->id}";
                    $isProgressionComplete = $quiz->progression && $quiz->progression->est_terminee;
                    $isPassed = false;
                    $bestTentative = $quiz->tentatives->first();
                    if ($bestTentative) {
                        $seuil = $quiz->seuil_reussite ?? 70;
                        $isPassed = $bestTentative->score >= $seuil;
                    }
                    $allSteps[] = [
                        'uniqueId' => $uid,
                        'isCompleted' => $isPassed || $isProgressionComplete,
                        'moduleId' => $mod->id,
                        'isUnlocked' => false, // will be calculated later
                    ];
                }
            }
        }

        // Now calculate module unlock status and find the first uncompleted step
        foreach ($modules as $index => $module) {
            $isPreviousModuleSuccessful = true; // Assume true for the first module
            if ($index > 0) {
                $previousModule = $modules[$index - 1];
                $isPreviousModuleSuccessful = false; // Reset for actual check

                // Check if all items in previous module are completed or passed
                $previousModuleSteps = array_filter($allSteps, fn($step) => $step['moduleId'] === $previousModule->id);
                $isPreviousModuleSuccessful = count($previousModuleSteps) > 0 && array_reduce($previousModuleSteps, fn($carry, $item) => $carry && $item['isCompleted'], true);
                
                // If previous module has quizzes, ensure at least one is passed
                if ($previousModule->quizzes->isNotEmpty() && !$isPreviousModuleSuccessful) {
                    foreach ($previousModule->quizzes as $quiz) {
                        $bestTentative = $quiz->tentatives->first();
                        $seuil = $quiz->seuil_reussite ?? 70;
                        if (($bestTentative && $bestTentative->score >= $seuil) || 
                            ($quiz->progression && $quiz->progression->est_terminee)) {
                            $isPreviousModuleSuccessful = true;
                            break;
                        }
                    }
                }
            }

            // Mark current module as unlocked if previous module is successful
            $module->is_unlocked = $isPreviousModuleSuccessful;
            if ($isPreviousModuleSuccessful) {
                $unlockedCount++;
            }
        }
        
        // Find the first uncompleted step that belongs to an unlocked module
        foreach ($allSteps as $index => $step) {
            $currentModule = $modules->firstWhere('id', $step['moduleId']);
            if ($currentModule && $currentModule->is_unlocked) {
                if (!$step['isCompleted']) {
                    $lastUncompletedStepUniqueId = $step['uniqueId'];
                    break; 
                }
            } else if (!$currentModule || !$currentModule->is_unlocked) {
                // If the current module is locked, all subsequent steps are also locked
                break;
            }
        }


        return Inertia::render('Auth/PlatformeMains/GestionParcours/EtudeParcours', [
            'parcour' => $parcour,
            'initialProgress' => [
                'unlockedCount' => $unlockedCount,
                'totalModules' => $modules->count(),
                'lastUncompletedStepUniqueId' => $lastUncompletedStepUniqueId,
            ]
        ]);
    }

    public function updateProgression(Request $request)
    {
        $validated = $request->validate([
            'parcour_id' => 'required|exists:parcours,id',
            'module_id' => 'required|exists:module_pedagogiques,id',
            'lecon_id' => 'nullable|exists:lecons,id',
            'quiz_id' => 'nullable|exists:quizzes,id',
            'temps_passe' => 'nullable|integer',
            'est_terminee' => 'boolean',
            'answers' => 'nullable|array' 
        ]);

        $user = auth()->user();

        if (empty($validated['lecon_id']) && empty($validated['quiz_id'])) {
            return response()->json(['error' => 'Missing lecon_id or quiz_id'], 400);
        }

        $serverScore = null;

        // Traitement du Quiz avec calcul de score définitif
        if (!empty($validated['quiz_id'])) {
            $quiz = \App\Models\GestionModules\Quizze::with(['questions.reponseAttendues', 'tentatives' => function($q) use ($user) {
                $q->where('user_id', $user->id);
            }])->findOrFail($validated['quiz_id']);
            
            $seuil = $quiz->seuil_reussite ?? 70;
            $tentativeMax = $quiz->tentative_max;
            $currentAttempts = $quiz->tentatives->count();
            $bestScore = $quiz->tentatives->max('score') ?? 0;

            // Bloquer si déjà réussi
            if ($bestScore >= $seuil) {
                return response()->json(['error' => 'Vous avez déjà réussi ce quiz.'], 403);
            }

            // Bloquer si max tentatives atteint
            if ($tentativeMax > 0 && $currentAttempts >= $tentativeMax) {
                return response()->json(['error' => 'Nombre maximum de tentatives atteint.'], 403);
            }
            
            $correctQuestionsCount = 0;
            $questions = $quiz->questions;
            $totalQuestions = $questions->count();
            
            $tentative = \App\Models\GestionModules\TentativeQuizze::create([
                'user_id' => $user->id,
                'quiz_id' => $quiz->id,
                'score' => 0,
                'statut' => 'en_cours'
            ]);

            $submittedAnswers = $request->input('answers', []);

            foreach ($questions as $question) {
                // Récupération des réponses de l'utilisateur pour cette question
                $userSelection = $submittedAnswers[$question->id] ?? [];
                if (!is_array($userSelection)) $userSelection = [$userSelection];
                $userSelection = array_map('intval', $userSelection);
                sort($userSelection);

                // Récupération des bonnes réponses attendues en base
                $correctAnswers = $question->reponseAttendues->filter(function($r) {
                    return (bool)$r->est_correcte;
                })->pluck('id')->toArray();
                $correctAnswers = array_map('intval', $correctAnswers);
                sort($correctAnswers);
                
                // Une question est considérée juste si la sélection correspond exactement aux réponses attendues
                $isCorrect = (count($correctAnswers) > 0) && ($userSelection === $correctAnswers);
                
                if ($isCorrect) {
                    $correctQuestionsCount++;
                }

                \App\Models\GestionModules\ReponseSoumise::create([
                    'tentative_quiz_id' => $tentative->id,
                    'question_id' => $question->id,
                    'valeur_saisie' => implode(',', $userSelection),
                    'correcte' => $isCorrect
                ]);
            }

            $serverScore = $totalQuestions > 0 ? round(($correctQuestionsCount / $totalQuestions) * 100) : 0;
            
            $tentative->update([
                'score' => $serverScore,
                'statut' => $serverScore >= $seuil ? 'reussi' : 'echoue'
            ]);

            if ($serverScore >= $seuil) {
                $validated['est_terminee'] = true;
            }
            
            $attemptsCount = $currentAttempts + 1;
        }

        $progression = Progression::firstOrNew([
            'user_id' => $user->id,
            'parcour_id' => $validated['parcour_id'],
            'module_pedagogique_id' => $validated['module_id'],
            'lecon_id' => $validated['lecon_id'] ?? null,
            'quiz_id' => $validated['quiz_id'] ?? null,
        ]);

        $progression->temps_passe = ($progression->temps_passe ?? 0) + ($validated['temps_passe'] ?? 0);

        if (!empty($validated['est_terminee']) && $validated['est_terminee'] == true) {
            if (!$progression->est_terminee) {
                $progression->est_terminee = true;
                $progression->date_completion = now();
            }
        }

        $progression->save();

        // Recalcul du taux de progression global du parcours
        $parcour = \App\Models\GestionModules\Parcour::with(['modules.lecons', 'modules.quizzes'])->findOrFail($validated['parcour_id']);
        $totalItems = 0;
        foreach($parcour->modules as $module) {
            $totalItems += $module->lecons->count();
            $totalItems += $module->quizzes->count();
        }

        $completedItems = Progression::where('user_id', $user->id)
            ->where('parcour_id', $validated['parcour_id'])
            ->whereNotNull('lecon_id') // On ne compte que les leçons/quizz réels, pas le résumé
            ->where('est_terminee', true)
            ->count();

        $taux = $totalItems > 0 ? ($completedItems / $totalItems) * 100 : 0;
        $progression->update(['taux_progression' => $taux]);

        // Recherche de l'inscription pour lier la progression
        $inscription = \App\Models\GestionModules\InscriptionParcour::where('user_id', $user->id)
            ->where('parcours_id', $validated['parcour_id'])
            ->first();

        if ($inscription) {
            // Création ou mise à jour de la progression globale (résumé)
            // On s'assure de ne pas envoyer de null si la base est capricieuse
            $summaryProgression = Progression::updateOrCreate([
                'user_id' => $user->id,
                'parcour_id' => $validated['parcour_id'],
                'module_pedagogique_id' => $validated['module_id'] ?? 0, // Utiliser l'id du module en cours pour le résumé si null pose problème
                'lecon_id' => null,
                'quiz_id' => null,
            ], [
                'taux_progression' => $taux,
                'est_terminee' => ($taux >= 100),
                'date_completion' => ($taux >= 100) ? now() : null,
            ]);

            $inscription->update([
                'progression_id' => $summaryProgression->id,
                'statut' => ($taux >= 100) ? \App\Models\GestionModules\InscriptionParcour::STATUT_TERMINE : \App\Models\GestionModules\InscriptionParcour::STATUT_EN_COURS,
                'date_fin' => ($taux >= 100) ? now() : null
            ]);
        }

        return response()->json([
            'success' => true, 
            'progression' => $progression, 
            'global_taux' => $taux,
            'server_score' => $serverScore,
            'attempts_count' => $attemptsCount ?? null
        ]);
    }

    public function homeParcours()
    {
        $parcour = Parcour::with('typeParcour')->get();

        return Inertia::render('Auth/PlatformeMains/GestionParcours/Home', [
            'parcour' => $parcour
        ]);
    }
    public function edit($id)
    {
        $parcour = Parcour::with('modules')->findOrFail($id);

        return Inertia::render('Auth/PlatformeMains/GestionParcours/Edit', [
            'parcour' => $parcour,
            'types' => TypeParcour::all(),
            'all_modules' => ModulePedagogique::select('id', 'titre')->get(),
            'attached_modules' => $parcour->modules->pluck('id')
        ]);
    }

    public function update(Request $request, $id)
    {
        $parcour = Parcour::findOrFail($id);

        $rules = [
            'type_parcours_id' => 'required|exists:types_parcours,id',
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'modules' => 'nullable|array',
            'modules.*' => 'exists:module_pedagogiques,id',
        ];

        // On ne valide la photo comme image que si un fichier est présent
        if ($request->hasFile('photo')) {
            $rules['photo'] = 'image|mimes:jpg,jpeg,png|max:2048';
        }

        $validated = $request->validate($rules);

        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($parcour->photo) {
                Storage::disk('public')->delete($parcour->photo);
            }
            // Enregistrement de la nouvelle photo
            $path = $request->file('photo')->store('parcours', 'public');
            $validated['photo'] = $path;
        } else {
            // Important : On retire photo des données validées si aucun fichier n'est envoyé 
            // pour ne pas écraser par null en base de données.
            unset($validated['photo']);
        }

        $parcour->update($validated);

        if ($request->has('modules')) {
            $syncData = [];
            foreach ($request->modules as $index => $moduleId) {
                $syncData[$moduleId] = ['ordre' => $index + 1];
            }
            $parcour->modules()->sync($syncData);
        }

        return Redirect::route('gestion.plateforme.parcours.index')->with('success', 'Parcours mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $parcour = Parcour::findOrFail($id);

        if ($parcour->photo) {
            Storage::disk('public')->delete($parcour->photo);
        }

        $parcour->delete();

        return Redirect::back()->with('success', 'Parcours supprimé avec succès.');
    }

    // --- Gestion des Types de Parcours ---

    public function storeTypeParcour(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:types_parcours,code',
            'libelle' => 'required|string|max:255',
        ]);

        TypeParcour::create($validated);

        return Redirect::back()->with('success', 'Type de parcours créé avec succès.');
    }

    public function updateTypeParcour(Request $request, $id)
    {
        $type = TypeParcour::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:types_parcours,code,' . $id,
            'libelle' => 'required|string|max:255',
        ]);

        $type->update($validated);

        return Redirect::back()->with('success', 'Type de parcours mis à jour avec succès.');
    }

    public function destroyTypeParcour($id)
    {
        $type = TypeParcour::findOrFail($id);

        // Vérifier si des parcours sont liés
        if ($type->parcours()->count() > 0) {
            return Redirect::back()->with('error', 'Impossible de supprimer ce type car il est associé à des parcours.');
        }

        $type->delete();

        return Redirect::back()->with('success', 'Type de parcours supprimé avec succès.');
    }
}
