<?php

namespace App\Http\Controllers;

use App\Enums\TypeUser;
use App\Models\UserGroup;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GroupUserController extends Controller
{

    public function index(Request $request)
    {
        $data = UserGroup::query();
//            ->whereNot("name", TypeUser::IRRIGANT->value);

        return Inertia::render('Auth/GroupUser/index', [
            "data" => $data->paginate(config('app.pagination.per_page')),
            "extra" => [
                "privileges" => UserGroup::$privileges
            ],
        ]);
    }

    public function show(UserGroup $userGroup)
    {
        return back()->with(['data' => $userGroup]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|unique:user_groups,name',
            'privileges' => 'present|array',
            'privileges.*' => ''
        ]);

        $data['privileges'] = array_unique($data['privileges']);
        UserGroup::create($data);

        return back()->with('message.success' , 'Enregistrement effectué');
    }

    public function update(Request $request, UserGroup $userGroup)
    {
        $data = $request->validate([
            'name' => 'required|unique:user_groups,name,'. $userGroup->id,
            'privileges' => 'present|array',
            'privileges.*' => ''
        ]);

        $data['privileges'] = array_unique($data['privileges']);
        $userGroup->update($data);
        return back()->with('message.success' , 'Modification effectué');
    }

    public function destroy(UserGroup $userGroup)
    {
        $userGroup->users()->update([
            "user_group_id" => null
        ]);
        $userGroup->delete();
        return back()->with('message.success' , 'Suppression effectué');
    }

}
