<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Enums\TypeUser;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): Response
    {
        if ($request->has('token')) {
            session(['pending_share_token' => $request->get('token')]);
        }
        
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        Log::info('Tentative d\'inscription', $request->all());

        $request->validate([
            'nom' => 'required|string|max:255',
            'pseudo' => 'required|string|max:255|unique:'.User::class,
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'nom' => $request->nom,
            'pseudo' => $request->pseudo,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'type' => TypeUser::ADMINISTRATEUR, // Ou une valeur par défaut appropriée
        ]);

        Log::info('Utilisateur créé avec succès', ['id' => $user->id]);

        event(new Registered($user));

        Auth::login($user);

        // Gérer le partage en attente si présent en session
        if (session()->has('pending_share_token')) {
            try {
                $token = session()->pull('pending_share_token');
                $documentService = app(\App\Services\DocumentService::class);
                $documentService->acceptShare($token, $user);
                session()->flash('success', 'Le document partagé a été ajouté à votre espace.');
                // Rediriger directement vers la GED pour voir le document
                return redirect()->route('gestion.documents');
            } catch (\Exception $e) {
                Log::error('Erreur acceptation partage après inscription: ' . $e->getMessage());
            }
        }

        return redirect(route('accueil', absolute: false));
    }
}
