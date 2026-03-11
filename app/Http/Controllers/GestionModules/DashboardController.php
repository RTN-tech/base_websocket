<?php

namespace App\Http\Controllers\GestionModules;

use App\Http\Controllers\Controller;
use App\Models\GestionModules\Parcour;
use App\Models\GestionModules\ModulePedagogique;
use App\Models\GestionModules\Lecon;
use App\Models\GestionModules\Ressource;
use App\Models\GestionModules\Quizze;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function indexStudent()
    {
        $user = auth()->user();

        // Inscriptions avec relation progression liée
        $inscriptions = \App\Models\GestionModules\InscriptionParcour::where('user_id', $user->id)
            ->with(['parcours.typeParcour', 'progression'])
            ->orderBy('updated_at', 'desc')
            ->get();

        // Certificats
        $certificats = \App\Models\GestionModules\Certification::where('user_id', $user->id)
            ->with('parcours')
            ->orderBy('date_emission', 'desc')
            ->get();

        // Prochaines étapes
        $prochainesEtapes = [];
        foreach ($inscriptions as $inscription) {
            $parcour = $inscription->parcours;
            if (!$parcour) continue;

            $prochaineLecon = \App\Models\GestionModules\Progression::where('user_id', $user->id)
                ->where('parcour_id', $parcour->id)
                ->where('est_terminee', false)
                ->whereNotNull('lecon_id')
                ->with(['lecon', 'modulePedagogique'])
                ->first();

            if ($prochaineLecon) {
                $prochainesEtapes[] = [
                    'parcours_nom' => $parcour->nom,
                    'module_titre' => $prochaineLecon->modulePedagogique->titre ?? '—',
                    'lecon_titre' => $prochaineLecon->lecon->titre ?? '—',
                    'parcours_id' => $parcour->id,
                    'progression' => $inscription->progression->taux_progression ?? 0
                ];
            }
        }

        return Inertia::render('Auth/PlatformeMains/Dashboard/IndexStudent', [
            'inscriptions' => $inscriptions,
            'certificats' => $certificats,
            'prochainesEtapes' => $prochainesEtapes,
            'stats' => [
                'total_inscriptions' => $inscriptions->count(),
                'parcours_termines' => $inscriptions->where('statut', \App\Models\GestionModules\InscriptionParcour::STATUT_TERMINE)->count(),
                'progression_moyenne' => $inscriptions->avg(fn($i) => $i->progression->taux_progression ?? 0) ?? 0,
            ]
        ]);
    }

    public function indexAdmin()
    {
        // Statistiques globales
        $stats = [
            'total_parcours' => Parcour::count(),
            'total_modules' => ModulePedagogique::count(),
            'total_lecons' => Lecon::count(),
            'total_ressources' => Ressource::count(),
            'total_quizzes' => Quizze::count(),
        ];

        // Distribution des parcours par type
        $parcoursParType = Parcour::select('type_parcours_id', DB::raw('count(*) as total'))
            ->with('typeParcour:id,libelle')
            ->groupBy('type_parcours_id')
            ->get()
            ->map(function ($item) {
                return [
                    'type' => $item->typeParcour ? $item->typeParcour->libelle : 'Non défini',
                    'count' => $item->total
                ];
            });

        // Distribution des modules par statut
        $modulesParStatut = ModulePedagogique::select('statut', DB::raw('count(*) as total'))
            ->groupBy('statut')
            ->get()
            ->map(function ($item) {
                return [
                    'statut' => $item->statut ?? 'Non défini',
                    'count' => $item->total
                ];
            });

        // Distribution des leçons par type
        $leconsParType = Lecon::select('type', DB::raw('count(*) as total'))
            ->groupBy('type')
            ->get()
            ->map(function ($item) {
                return [
                    'type' => $item->type ?? 'Non défini',
                    'count' => $item->total
                ];
            });

        // Parcours récents (5 derniers)
        $parcoursRecents = Parcour::with('typeParcour:id,libelle')
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($parcour) {
                return [
                    'id' => $parcour->id,
                    'nom' => $parcour->nom,
                    'type' => $parcour->typeParcour ? $parcour->typeParcour->libelle : '—',
                    'updated_at' => $parcour->updated_at->diffForHumans(),
                    'created_at' => $parcour->created_at->format('d/m/Y'),
                ];
            });

        // Modules récents (5 derniers)
        $modulesRecents = ModulePedagogique::orderBy('updated_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($module) {
                return [
                    'id' => $module->id,
                    'titre' => $module->titre,
                    'niveau' => $module->niveau ?? '—',
                    'statut' => $module->statut,
                    'updated_at' => $module->updated_at->diffForHumans(),
                    'created_at' => $module->created_at->format('d/m/Y'),
                ];
            });

        // Leçons récentes (5 dernières)
        $leconsRecentes = Lecon::with('modulePedagogique:id,titre')
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($lecon) {
                return [
                    'id' => $lecon->id,
                    'titre' => $lecon->titre,
                    'module' => $lecon->modulePedagogique ? $lecon->modulePedagogique->titre : '—',
                    'type' => $lecon->type ?? '—',
                    'obligatoire' => $lecon->obligatoire,
                    'updated_at' => $lecon->updated_at->diffForHumans(),
                    'created_at' => $lecon->created_at->format('d/m/Y'),
                ];
            });

        // Activités récentes (dernières modifications tous types confondus)
        $activitesRecentes = collect()
            ->merge(Parcour::orderBy('updated_at', 'desc')->limit(3)->get()->map(function ($item) {
                return [
                    'type' => 'parcours',
                    'titre' => $item->nom,
                    'action' => 'Modifié',
                    'date' => $item->updated_at->diffForHumans(),
                ];
            }))
            ->merge(ModulePedagogique::orderBy('updated_at', 'desc')->limit(3)->get()->map(function ($item) {
                return [
                    'type' => 'module',
                    'titre' => $item->titre,
                    'action' => 'Modifié',
                    'date' => $item->updated_at->diffForHumans(),
                ];
            }))
            ->merge(Lecon::orderBy('updated_at', 'desc')->limit(3)->get()->map(function ($item) {
                return [
                    'type' => 'leçon',
                    'titre' => $item->titre,
                    'action' => 'Modifié',
                    'date' => $item->updated_at->diffForHumans(),
                ];
            }))
            ->sortByDesc('date')
            ->take(10)
            ->values();

        return Inertia::render('Auth/PlatformeMains/Dashboard/IndexAdmin', [
            'stats' => $stats,
            'parcoursParType' => $parcoursParType,
            'modulesParStatut' => $modulesParStatut,
            'leconsParType' => $leconsParType,
            'parcoursRecents' => $parcoursRecents,
            'modulesRecents' => $modulesRecents,
            'leconsRecentes' => $leconsRecentes,
            'activitesRecentes' => $activitesRecentes,
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
