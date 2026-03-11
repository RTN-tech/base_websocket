<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Services\FileService;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    protected FileService $fileService;

    public function __construct()
    {
        $this->fileService = new FileService('/users_files');
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): Response
    {
        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

//        return back();
//        return redirect()->route('accueil')->with('message.success', "modification profile enregistrée avec succès");
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('message.success', "modification profile enregistrée avec succès");

    }

    public function uploadAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar_file' => "required|image|mimes:jpg,jpeg,png"
        ]);

        $user = $request->user();
        if ($request->hasFile('avatar_file')) {
            $imagePath = $this->fileService->uploadImage($request->file('avatar_file'), $user->id);
            $user->update(['photo' => $imagePath]);
        }

//        $url = $this->storeUserImage($request, $request->user());
//
//        if($url !== $request->user()->avatar)
//        {
//            $oldPath = Str::replace('/images/', '', $request->user()->avatar);
//            Storage::disk('images')->delete($oldPath);
//
//            $request->user()->update([
//                'avatar' => $url
//            ]);
//        }

        return back()->with('message.success', "Photo de profil mise à jour avec succès");
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current-password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
