<?php

namespace App\Http\Controllers;

use App\Models\Groupe;
use App\Models\User;
use App\Services\GroupeService;
use App\Utils\ExtractFiltre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class GroupeController extends Controller
{
    protected $service;

    public function __construct(GroupeService $groupeService)
    {
        $this->service = $groupeService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = ExtractFiltre::extractFilter($request, ['recherche']);
        
        // On ne veut que les groupes où l'utilisateur est membre ou créateur
        $user = Auth::user();
        $query = Groupe::query()
            ->where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhereHas('users', function($uq) use ($user) {
                      $uq->where('users.id', $user->id);
                  });
            });

        if (!empty($filters['recherche'])) {
            $query->where('nom', 'like', '%' . $filters['recherche'] . '%');
        }

        $groupes = $query->with(['createur', 'users'])->get();

        if ($request->wantsJson()) {
            return response()->json([
                'data' => $groupes
            ]);
        }

        return Inertia::render("Auth/GestionElectroniqueDocs/Index", [
            "groupes" => $groupes,
            "filters" => $filters
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'users' => 'nullable|array',
            'users.*' => 'exists:users,id'
        ]);

        $validated['user_id'] = Auth::id();
        
        $output = $this->service->create($validated);

        if ($request->wantsJson()) {
            return response()->json($output);
        }

        if (!empty($output['error'])) {
            return back()->with('error', $output['message']);
        }
        return back()->with('success', $output['message']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Groupe $groupe)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'users' => 'nullable|array',
            'users.*' => 'exists:users,id'
        ]);

        if ($groupe->user_id !== Auth::id()) {
            return response()->json(['error' => true, 'message' => 'Accès refusé'], 403);
        }

        $output = $this->service->update($groupe, $validated);

        if ($request->wantsJson()) {
            return response()->json($output);
        }

        if (!empty($output['error'])) {
            return back()->with('error', $output['message']);
        }

        return back()->with('success', $output['message']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Groupe $groupe)
    {
        if ($groupe->user_id !== Auth::id()) {
            return response()->json(['error' => true, 'message' => 'Accès refusé'], 403);
        }

        $output = $this->service->delete($groupe);

        return back()->with('success', $output['message']);
    }
}
