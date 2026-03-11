<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CampagnesController;
use App\Http\Controllers\CommunicationController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GestionElectroniquedocsController;
use App\Http\Controllers\GestionLogisticController;
use App\Http\Controllers\GestionModules\DashboardController;
use App\Http\Controllers\GestionModules\GestionModulesController;
use App\Http\Controllers\GestionModules\LeconController;
use App\Http\Controllers\GestionModules\ParcourController;
use App\Http\Controllers\GestionModules\QuizzController;
use App\Http\Controllers\GestionModules\RessourceController;
use App\Http\Controllers\GestionRessourcesController;
use App\Http\Controllers\GestionProjetController;
use App\Http\Controllers\JalonController;
use App\Http\Controllers\ParamStatusTacheController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PtmController;
use App\Http\Controllers\PttController;
use App\Http\Controllers\RoleUserController;
use App\Http\Controllers\TacheController;
use App\Http\Controllers\UserAccountController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


Route::get('/', function () {
    return redirect()->route('login');
});

// Route pour la page 403
Route::get('/403', function () {
    return Inertia::render('Auth/Security/403');
})->name('403');

//Route::get('/dashboard', function () {
//    return Inertia::render('Dashboard');
//})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(callback: function () {

    Route::get('/accueil', fn() => Inertia::render('Auth/Menu/Index'))->name("accueil");

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'uploadAvatar'])->name('profile.avatar');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    //Liste utilisateurs
    Route::get('/utilisateurs', [UserAccountController::class, 'index'])->name('users.index');
    Route::post('/utilisateurs', [UserAccountController::class, 'create'])->name('users.create');
    Route::put('/utilisateurs/{user}', [UserAccountController::class, 'update'])->name('users.update');
    Route::delete('/utilisateurs/{user}', [UserAccountController::class, 'destroy'])->name('users.delete');

    Route::middleware([])->group(callback: function () {

        Route::resource('campagne', CampagnesController::class);
        Route::get("campagne/select/{campagne}", [CampagnesController::class, 'selectDefaultCampagne'])->name("campagne.select");
        Route::get("campagne/select/{campagne}/default", [CampagnesController::class, 'setDefaultCampagne'])->name("campagne.default");
    });

    Route::get('/activity-logs', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity-logs.index');

});


require __DIR__ . '/auth.php';
