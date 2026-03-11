<?php

namespace App\Http\Controllers;

use App\Enums\RoleName;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class PermissionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $filters = Validator::make($request->all(), [
            "search" => "sometimes|string",
        ])->safe()->all();

        $search = $filters["search"] ?? null;

        $roles = Role::query()->with('permissions')
            ->when($search, fn($query) => $query->where('name', 'like', '%' . $search . '%'))
            ->when(!$user->hasRole(RoleName::SUPER_ADMIN->value), fn($query) => $query->whereNotIn('name', [RoleName::SUPER_ADMIN->value, RoleName::ADMIN->value]));

        return Inertia::render('Auth/Security/Permission/index', [
            'data' => $roles->paginate(config('app.pagination.per_page')),
            'extra_data' => [
                'permissions' => Permission::PERMISSIONS_DATA,
                'protected_roles' => [RoleName::ADMIN->value, RoleName::SUPER_ADMIN->value]
            ],
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function update(Request $request, Role $permission_user)
    {
        $role_user = $permission_user;

        if ($role_user->name === RoleName::SUPER_ADMIN->value && !$request->user()->hasRole(RoleName::SUPER_ADMIN->value)) {
            return back()->with('message.error', 'Impossible de modifier le rôle SUPER ADMIN.');
        }

        $request->validate([
            'permissions' => 'nullable|array',
        ]);

        DB::beginTransaction();
        $permissions = array_unique(array_merge($request->permissions ?? [], ['accueil']));
        $role_user->syncPermissions($permissions);
        DB::commit();

        return back()->with('message.success', 'Permissions du rôle mises à jour avec succès');
    }
}
