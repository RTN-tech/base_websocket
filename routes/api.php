<?php

use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\DocumentController;
//use App\Http\Controllers\InscriptionController;
//use App\Http\Controllers\TravailController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('login', [ApiAuthController::class, 'login']);

Route::middleware(['auth:api', 'check_api_auth'])->group(callback: function (){

//    Route::post('checkin', [TravailController::class, 'chekin']);
//    Route::post('checkout', [TravailController::class, 'checkout']);

//    Route::post('autoriser-hs-entree', [TravailController::class, 'authoriserHeureSupEntree']);
//    Route::post('autoriser-hs-sortie', [TravailController::class, 'authoriserHeureSupSortie']);
//    Route::post('supprimer-hs-entree', [TravailController::class, 'suppHeureSupEntree']);
//    Route::post('supprimer-hs-sortie', [TravailController::class, 'suppHeureSupSortie']);

//    Route::post('checkin-pause', [TravailController::class, 'chekinPause']);
//    Route::post('checkout-pause', [TravailController::class, 'checkoutPause']);
//    Route::get('get-emp-info/{matricule}', [InscriptionController::class, 'item']);

//    Route::get('enregistrer-note/{matricule}/{note_employe}', [TravailController::class, 'enregistrer_note']);
//    Route::get('edit-statut-verifidentite/{matricule}', [TravailController::class, 'editstatutverifidentite']);

    Route::get('/me', fn (Request $request) => $request->user());

    // Routes pour la gestion des documents
    Route::prefix('documents')->group(function () {
        Route::get('/', [DocumentController::class, 'index']); // Lister documents
        Route::post('/folder', [DocumentController::class, 'createFolder']); // Créer dossier
        Route::post('/upload', [DocumentController::class, 'upload']); // Uploader fichiers
        Route::get('/{document}', [DocumentController::class, 'show']); // Afficher document
        Route::get('/{document}/download', [DocumentController::class, 'download']); // Télécharger
        Route::patch('/{document}/rename', [DocumentController::class, 'rename']); // Renommer
        Route::patch('/{document}/move', [DocumentController::class, 'move']); // Déplacer
        Route::get('/search', [DocumentController::class, 'search']); // Rechercher
        Route::delete('/{document}', [DocumentController::class, 'destroy']); // Supprimer
    });

});


