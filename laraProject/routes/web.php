<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrganizerController;

/*
|--------------------------------------------------------------------------
| LIVELLO 1 — PUBBLICO
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicController::class, 'home'])
    ->name('home');

Route::get('/catalog', [PublicController::class, 'catalog'])
    ->name('catalog');

Route::get('/catalog/filter', [PublicController::class, 'filterEvents'])
    ->name('catalog.filter');

Route::get('/event/{id}', [PublicController::class, 'showEvent'])
    ->name('event.detail');

Route::post('/event/{id}/participate', [PublicController::class, 'toggleParticipation'])
    ->name('event.participate');

Route::get('/where', [PublicController::class, 'where'])
    ->name('where');

    /*
|--------------------------------------------------------------------------
| LIVELLO 2 — CLIENTE
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:2'])->group(function () {

    // Profilo
    Route::get('/user/profile', [UserController::class, 'index'])
        ->name('user.profile');

    Route::post('/user/profile/update', [UserController::class, 'updateProfile'])
        ->name('user.profile.update');

    // Acquisto biglietti
    Route::get('/user/buy/{eventId}', [UserController::class, 'buy'])
        ->name('user.buy');

    Route::post('/user/buy/{eventId}/store', [UserController::class, 'storePurchase'])
        ->name('user.buy.store');

    // Riepilogo acquisto
    Route::get('/user/purchase/{purchaseId}/summary', [UserController::class, 'purchaseSummary'])
        ->name('purchase.summary');

    // Storico acquisti
    Route::get('/user/history', [UserController::class, 'history'])
        ->name('user.history');
});

/*
|--------------------------------------------------------------------------
| LIVELLO 3 — ORGANIZZATORE
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:3'])->group(function () {

    // Dashboard eventi
    Route::get('/organizer/events', [OrganizerController::class, 'index'])
        ->name('organizer.events');

    // Crea evento
    Route::get('/organizer/events/create', [OrganizerController::class, 'create'])
        ->name('organizer.events.create');
    Route::post('/organizer/events/store', [OrganizerController::class, 'store'])
        ->name('organizer.events.store');

    // Modifica evento
    Route::get('/organizer/events/{id}/edit', [OrganizerController::class, 'edit'])
        ->name('organizer.events.edit');
    Route::post('/organizer/events/{id}/update', [OrganizerController::class, 'update'])
        ->name('organizer.events.update');

    // Eliminazione evento
    Route::get('/organizer/events/{id}/delete', [OrganizerController::class, 'delete'])
        ->name('organizer.events.delete');
    Route::post('/organizer/events/{id}/destroy', [OrganizerController::class, 'destroy'])
        ->name('organizer.events.destroy');

    // Report vendite evento
    Route::get('/organizer/events/{id}/report', [OrganizerController::class, 'report'])
        ->name('organizer.events.report');
});

/*
|--------------------------------------------------------------------------
| LIVELLO 4 — AMMINISTRATORE
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:4'])->group(function () {

    // Dashboard admin
    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    // Gestione clienti
    Route::get('/admin/clients', [AdminController::class, 'manageClients'])
        ->name('admin.clients');
    Route::post('/admin/clients/{id}/delete', [AdminController::class, 'deleteClient'])
        ->name('admin.clients.delete');

    // Gestione organizzatori
    Route::get('/admin/organizers', [AdminController::class, 'manageOrganizers'])
        ->name('admin.organizers');

    Route::get('/admin/organizers/create', [AdminController::class, 'createOrganizer'])
        ->name('admin.organizers.create');
    Route::post('/admin/organizers/store', [AdminController::class, 'storeOrganizer'])
        ->name('admin.organizers.store');

    Route::get('/admin/organizers/{id}/edit', [AdminController::class, 'editOrganizer'])
        ->name('admin.organizers.edit');
    Route::post('/admin/organizers/{id}/update', [AdminController::class, 'updateOrganizer'])
        ->name('admin.organizers.update');

    Route::post('/admin/organizers/{id}/delete', [AdminController::class, 'deleteOrganizer'])
        ->name('admin.organizers.delete');

    // Report vendite globali
    Route::get('/admin/reports/global', [AdminController::class, 'globalSales'])
        ->name('admin.reports.global');
});

require __DIR__.'/auth.php';