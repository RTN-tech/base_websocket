<?php

namespace App\Http\Controllers;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $users = User::query()
            ->where('id', '!=', Auth::id())
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nom', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->paginate(15)
            ->withQueryString();

        return back()->with([
            'flash' => [
                'data' => $users
            ]
        ]);
    }

    public function indexUser(Request $request)
    {
        $users = User::query()
            ->with(['roles'])
            ->whereHas("roles", function ($q) use ($request) {
                $q->when(
                    !$request->user()->hasRole(RoleName::SUPER_ADMIN->value),
                    fn($query) => $query->where("name", "!=", RoleName::SUPER_ADMIN->value)
                );
            })
            ->orderBy("nom")
            ->get();

        $roles = Role::query()
            ->when(!$request->user()->hasRole(RoleName::SUPER_ADMIN->value), function ($query) {
                $query->where('name', '!=', RoleName::SUPER_ADMIN->value);
            })
            ->orderBy('name')
            ->get(['id', 'name']); // ✅ Retourner id et name directement

        return Inertia::render('Auth/Users/index', [
            'users' => $users,
            'roles' => $roles,
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'pseudo' => 'nullable|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:users,email',
            'role' => "required|exists:roles,name",
            'password' => ['required', 'confirmed', Password::defaults()],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ]);

        try {
            DB::beginTransaction();

            $data = [
                'nom' => $request->nom,
                'pseudo' => $request->pseudo,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ];

            // ✅ Gestion de la photo
            if ($request->hasFile('photo')) {
                $data['photo'] = $request->file('photo')->store('profile-photos', 'public');
            }

            $user = User::create($data);

            $user->syncRoles($request->role);

            DB::commit();

            return back()->with("message.success", "Utilisateur créé avec succès");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with("message.error", "Erreur lors de la création de l'utilisateur");
        }
    }



    public function update(Request $request, User $user)
    {
        $currentUser = $request->user();

        // 🔒 Empêcher la modification d'un SUPER ADMIN par un non-SUPER ADMIN
        if ($user->hasRole(RoleName::SUPER_ADMIN->value) && !$currentUser->hasRole(RoleName::SUPER_ADMIN->value)) {
            return back()->with('message.error', 'Vous n\'êtes pas autorisé à modifier un SUPER ADMIN.');
        }

        $request->validate([
            'nom' => 'required|string|max:255',
            'pseudo' => 'nullable|string|max:255',
            'email' => 'required|string|email|unique:users,email,' . $user->id,
            'role' => 'required|string|exists:roles,name',
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ]);

        // 🔒 Empêcher un non-SUPER ADMIN de promouvoir quelqu'un en SUPER ADMIN
        if ($request->role === RoleName::SUPER_ADMIN->value && !$currentUser->hasRole(RoleName::SUPER_ADMIN->value)) {
            return back()->with('message.error', 'Vous n\'êtes pas autorisé à assigner le rôle SUPER ADMIN.');
        }

        // 🔒 Empêcher un utilisateur de modifier son propre rôle
        if ($user->id === $currentUser->id) {
            return back()->with('message.error', 'Vous ne pouvez pas modifier votre propre rôle.');
        }

        $data = $request->except(['photo', 'role', '_method']);

        // ✅ Gestion de la photo
        if ($request->hasFile('photo')) {
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
            $data['photo'] = $request->file('photo')->store('profile-photos', 'public');
        }

        // ✅ Mettre à jour la colonne "role" dans la table users
        $data['role'] = $request->role;

        // ✅ Mise à jour des infos de base
        $user->update($data);

        // ✅ Synchroniser le rôle Spatie
        $user->syncRoles([$request->role]);

        return back()->with('message.success', 'Utilisateur mis à jour avec succès');
    }


    /**
     * Supprimer un utilisateur
     */
    public function destroy(Request $request, User $user)
    {
        if (User::count() <= 1) {
            return back()->with('message.error', 'Impossible de supprimer le dernier utilisateur.');
        }

        if ($user->id === $request->user()->id) {
            return back()->with('message.error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        if ($user->hasRole(RoleName::SUPER_ADMIN->value) && !$request->user()->hasRole(RoleName::SUPER_ADMIN->value)) {
            return back()->with('message.error', 'Vous n\'êtes pas autorisé à supprimer un SUPER ADMIN.');
        }

        $user->delete();

        return back()->with('message.success', 'Utilisateur supprimé avec succès.');
    }

}
