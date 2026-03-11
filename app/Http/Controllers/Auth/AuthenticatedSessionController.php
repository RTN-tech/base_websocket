<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
//        $request->authenticate();
//        $request->session()->regenerate();
//
//        return redirect()->intended(route('accueil', absolute: false));

        $request->validated();

        if ($request->se_connecter()) {
            $request->session()->regenerate();

            // Gérer le partage en attente si présent en session
            if (session()->has('pending_share_token')) {
                try {
                    $token = session()->pull('pending_share_token');
                    $user = Auth::user();
                    $documentService = app(\App\Services\DocumentService::class);
                    $documentService->acceptShare($token, $user);
                    session()->flash('success', 'Le document partagé a été ajouté à votre espace.');
                    return redirect()->route('gestion.documents');
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Erreur acceptation partage après connexion: ' . $e->getMessage());
                }
            }

            return redirect()->intended(route('accueil'));
        }

//        return back()->withErrors([
//            'pseudo' => 'Les informations de connexion sont incorrectes.',
//        ]);
        throw ValidationException::withMessages([
            'email' => trans('auth.failed'),
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
