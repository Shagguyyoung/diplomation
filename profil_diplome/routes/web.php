<?php

use App\Http\Controllers\ProfilController;

/* AUDITEUR */
Route::get('/login', [ProfilController::class, 'login'])->name('login');
Route::get('/auditeur', [ProfilController::class, 'index'])
    ->middleware('auth');

/* ADMIN */
Route::get('/admin/diplome', [ProfilController::class, 'diplome']);
Route::get('/admin/export', [ProfilController::class, 'export']);
Route::get('/admin/import', [ProfilController::class, 'import']);

Route::get('/admin/etudiants/{id}',
    [ProfilController::class, 'etudiants_show'])
    ->name('admin.etudiants.show');

    //route de filtrage ///
Route::get('/admin/diplome/{promotion?}',
    [ProfilController::class, 'diplome'])
    ->name('admin.diplome');

    // route affichage
    Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/diplomes', [ProfilController::class, 'diplome'])
        ->name('diplome');

    Route::get('/etudiants/{id}', [ProfilController::class, 'etudiants_show'])
        ->name('etudiants.show');
});
