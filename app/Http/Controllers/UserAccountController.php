<?php

namespace App\Http\Controllers;

use App\Enums\TypeUser;
use App\Models\User;
use App\Models\Campagne;
use App\Models\UserGroup;
use App\Services\ActivityLogService;
use App\Services\FileService;
use App\Services\UserGroupService;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Illuminate\Validation\Rules;

class UserAccountController extends Controller
{

    protected FileService $fileService;
    private $service;
    private $userGroupService;


    public function __construct()
    {
        $this->fileService = new FileService('/users_files');
    }

    public function index(Request $request)
    {

        $query = User::filtered();

        $utilisateurs = $query->orderBy('nom')
            ->paginate(config('app.pagination.per_page'));

        $types = [];
        foreach (TypeUser::cases() as $type) {
            $types[] = [
                'label' => User::getRole($type),
                'value' => $type->value
            ];
        }

//        $user_groupes = UserGroup::orderBy('name')->get()->map(function ($f) {
//            return [
//                'value' => $f->id,
//                'label' => $f->name
//            ];
//        });

        return Inertia::render("Auth/Users/index", [
            'users' => $utilisateurs,
//            'user_groupes' => $user_groupes,
            'types' => $types,
            'input' => [
                'q' => $request->input('q'),
            ]
        ]);

    }

    public function show(Request $request, User $users)
    {

        return Inertia::render("Auth/utilisateurs/Show", []);
    }

    public function create(Request $request)
    {

        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'pseudo' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:' . User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
//            'password' => ['required_with:password_confirmation', 'confirmed', $request->password ? Rules\Password::default() : ''],
//            'type' => ['required', Rule::enum(TypeUser::class)],
//            'type' => TypeUser::CONTROLLEUR,
            'user_group_id' => 'required|exists:user_groups,id',
            // 'photo' => 'required',

        ]);

        // $data['email'] = $data['login']."@gmail.com";
        $data['password'] = Hash::make($data['password']);
        $data['email_verified_at'] = date("Y-m-d H:i:s");
        $data['remember_token'] = Str::random(14);
        // $data['old_password'] = Hash::make($data['password']);
        // $data['statut'] = "ACTIVE";
        // $data['date_modification'] = date('Y-m-d H:i:s');
        // $data['photo'] =

        // if($data['type'] !== TypeUser::CONTROLLEUR->value) $data['campagnes_id'] = null;

        // $data['password'] = sha1($data['password']);

//        dd($data);

        $user = User::create([...$data, "type" => TypeUser::ADMINISTRATEUR]);
        if ($request->hasFile('img')) {
            $imagePath = $this->fileService->uploadImage($request->file('img'), $user->id);
            $user->update(['img' => $imagePath]);
        }

        return back()->with('message.success', "L'utilisateur " . $user->nom . " a été enrégistrer avec succès");
    }

    public function update(Request $request, User $user)
    {

        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'pseudo' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:' . User::class . ',email,' . $user->id,
            'password' => ['required_with:password_confirmation', 'confirmed', $request->password ? Rules\Password::default() : ''],
//            'type' => ['required', Rule::enum(TypeUser::class)],
//            'type' => TypeUser::CONTROLLEUR,
            'user_group_id' => 'required|exists:user_groups,id',
            // 'campagnes_id' => 'required',
            // 'photo' => 'required',

        ]);

        // $data['date_modification'] = date('Y-m-d H:i:s');
        // $data['email'] = $data['login']."@gmail.com";
        // $data['old_password'] = Hash::make($data['password']);

        $data['email_verified_at'] = date("Y-m-d H:i:s");
        $data['remember_token'] = Str::random(14);

        // if($data['type'] !== TypeUser::CONTROLLEUR->value) $data['campagnes_id'] = null;
        if ($data['password']) $data['password'] = Hash::make($data['password']);
        else unset($data['password']);

        $user->update($data);

        if ($request->hasFile('img')) {
            $imagePath = $this->fileService->uploadImage($request->file('img'), $user->id);
            $user->update(['img' => $imagePath]);
        }

        return back()->with('message.success', "Les informations de l'utilisateur " . $user->nom . " ont été modifier avec succès");
    }

    public function destroy(User $user)
    {
        $user->delete();

        // $user->update(['etat_suppression' => 1]);

        return back()->with('message.success', 'L\'utilisateur ' . $user->nom . ' a été supprimer avec succès');
    }

}
