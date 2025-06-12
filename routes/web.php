<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChargeCollecteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EtatController;
use App\Http\Controllers\ImmeubleController;
use App\Http\Controllers\RecuController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/welcome', function () {
    return 'Bienvenue sur le tableau de bord !';
})->name('welcome')->middleware('auth');


    Route::middleware('auth')->group(function () {
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');
    Route::post('/user/add', [AdminController::class, 'addUser'])->name('addUser');
    
    Route::post('/dashboard/syndic', [AdminController::class, 'addUser'])->name('addUser');
    
    Route::get('/etat', [EtatController::class, 'getDashboard'])->name('etat');
    Route::post('/immeuble/add', [ImmeubleController::class, 'create'])->name('immeuble.create');
    Route::put('/immeubles/{id}', [ImmeubleController::class, 'update'])->name('immeuble.update');
    Route::delete('/immeubles/{id}', [ImmeubleController::class, 'destroy'])->name('immeuble.destroy');

    Route::match(['get', 'post'], '/dashboard/collecteur', [DashboardController::class, 'collecteur'])->name('dashboard.collecteur');

    //Route::get('/dashboard/collecteur', [DashboardController::class, 'collecteur'])->name('dashboard.collecteur');
    Route::get('/dashboard/syndic', [DashboardController::class, 'syndic'])->name('dashboard.syndic');
    Route::get('/dashboard/coproprietaire', [DashboardController::class, 'coproprietaire'])->name('dashboard.coproprietaire');
    Route::get('/dashboard/regisseur', [DashboardController::class, 'regisseur'])->name('dashboard.regisseur');
    Route::get('/immeuble/appartement/{id}', [ImmeubleController::class, 'appartement'])->name('immeubles.appartement');
    Route::get('/immeuble/available/{id}', [ImmeubleController::class, 'emptyAppartement'])->name('immeubles.available');
    Route::post('/versement', [ChargeCollecteController::class, 'storeVersement'])->name('versement.store');
    Route::get('/recu/update/{id}', [RecuController::class, 'edit'])->name('recus.edit');
    Route::get('/recu/{id}', [RecuController::class, 'generate'])->name('recu.imprimer');
    Route::put('/recus/{id}', [RecuController::class, 'update'])->name('recus.update');
    

    Route::put('/utilisateurs/{id}', [AdminController::class, 'updateUser'])->name('updateUser');
    Route::delete('/utilisateurs/{id}', [AdminController::class, 'destroyUser'])->name('user.delete');

    Route::post('/etats/journalier', [EtatController::class, 'getEtatsJournaliers'])->name('etats.journalier');
    Route::post('/etats/mensuel', [EtatController::class, 'getEtatsMensuels'])->name('etats.mensuel');

    Route::get('/etats/journalier/form', [EtatController::class, 'showFormEtatsJournaliers'])->name('etats.journalier.form');
    //Route::post('/etats/journalier', [EtatController::class, 'postEtatsJournaliers'])->name('etats.journalier.post');

    Route::get('/etats/mensuel', [EtatController::class, 'showFormEtatsMensuels'])->name('etats.mensuel.form'); 
    Route::post('/bbnn', [DashboardController::class, 'send'])->name('syndic.contact'); 
    //Route::post('/etats/mensuel', [EtatController::class, 'postEtatsMensuels'])->name('etats.mensuel.post');
    Route::get('/valider/{id}',[RecuController::class,'valider'])->name('valider');
    Route::get('/financialData',[EtatController::class,'financialData'])->name('financial-data');
});
