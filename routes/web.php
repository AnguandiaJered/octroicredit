<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{ LoginController, DashboardController, ClientController, CompteController,
    CreditController, DemandeController, UserController, EcheanceController, GarantieController,
    PenaliteController, RemboursementController };

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::group(['prefix' => 'creditsoft'], function () {
    Route::get('/', [DashboardController::class,'index'])->name('home');

    Route::controller(LoginController::class)->group(function () {
        Route::get('/signin', 'signin')->name('signin');
        Route::get('/login', 'signin')->name('login');

        Route::get('/logout', 'logout')->name('logout');
        Route::get('/signup', 'signup')->name('signup');
        Route::post('/register', 'register')->name('register');
        Route::post('/login', 'login')->name('auth.login');
    });

    Route::controller(UserController::class)->group(function () {
        Route::get('/users', 'index')->name('users.index');
        Route::get('/users/search', 'search')->name('users.search');
        Route::post('/users', 'store')->name('users.store');
        Route::get('/users/{id}', 'show')->name('users.show');
        Route::post('/users/update', 'update')->name('users.update');
        Route::get('/users/{id}', 'destroy')->name('users.destroy');
    });

    Route::controller(CompteController::class)->group(function () {
        Route::get('/compte', 'index')->name('compte.index');
        Route::get('/compte/search', 'search')->name('compte.search');
        Route::post('/compte', 'store')->name('compte.store');
        Route::get('/compte/{id}', 'show')->name('compte.show');
        Route::post('/compte/update', 'update')->name('compte.update');
        Route::get('/compte/{id}', 'destroy')->name('compte.destroy');
    });

    Route::controller(CreditController::class)->group(function () {
        Route::get('/credit', 'index')->name('credit.index');
        Route::get('/credit/search', 'search')->name('credit.search');
        Route::post('/credit', 'store')->name('credit.store');
        Route::get('/credit/{id}', 'show')->name('credit.show');
        Route::post('/credit/update', 'update')->name('credit.update');
        Route::get('/credit/{id}', 'destroy')->name('credit.destroy');
    });

    Route::controller(DemandeController::class)->group(function () {
        Route::get('/demande', 'index')->name('demande.index');
        Route::get('/demande/search', 'search')->name('demande.search');
        Route::post('/demande', 'store')->name('demande.store');
        Route::get('/demande/{id}', 'show')->name('demande.show');
        Route::put('/demande/{id}', 'update')->name('demande.update');
        Route::get('/demande/{id}', 'destroy')->name('demande.destroy');
    });

    Route::controller(EcheanceController::class)->group(function () {
        Route::get('/echeancier', 'index')->name('echeancier.index');
        Route::get('/echeancier/search', 'search')->name('echeancier.search');
        Route::post('/echeancier', 'store')->name('echeancier.store');
        Route::get('/echeancier/{id}', 'show')->name('echeancier.show');
        Route::put('/echeancier/{id}', 'update')->name('echeancier.update');
        Route::get('/echeancier/{id}', 'destroy')->name('echeancier.destroy');
    });

    Route::controller(GarantieController::class)->group(function () {
        Route::get('/garantie', 'index')->name('garantie.index');
        Route::get('/garantie/search', 'search')->name('garantie.search');
        Route::post('/garantie', 'store')->name('garantie.store');
        Route::get('/garantie/{id}', 'show')->name('garantie.show');
        Route::put('/garantie/{id}', 'update')->name('garantie.update');
        Route::get('/garantie/{id}', 'destroy')->name('garantie.destroy');
    });

    Route::controller(PenaliteController::class)->group(function () {
        Route::get('/penalite', 'index')->name('penalite.index');
        Route::get('/penalite/search', 'search')->name('penalite.search');
        Route::post('/penalite', 'store')->name('penalite.store');
        Route::get('/penalite/{id}', 'show')->name('penalite.show');
        Route::post('/penalite/update', 'update')->name('penalite.update');
        Route::get('/penalite/{id}', 'destroy')->name('penalite.destroy');
    });

    Route::controller(RemboursementController::class)->group(function () {
        Route::get('/remboursement', 'index')->name('remboursement.index');
        Route::get('/remboursement/search', 'search')->name('remboursement.search');
        Route::post('/remboursement', 'store')->name('remboursement.store');
        Route::get('/remboursement/{id}', 'show')->name('remboursement.show');
        Route::post('/remboursement/update', 'update')->name('remboursement.update');
        Route::get('/remboursement/{id}', 'destroy')->name('remboursement.destroy');
    });

    Route::controller(ClientController::class)->group(function () {
        Route::get('/client', 'index')->name('client.index');
        Route::get('/client/search', 'search')->name('client.search');
        Route::post('/client', 'store')->name('client.store');
        Route::get('/client/{id}', 'show')->name('client.show');
        Route::post('/client/update', 'update')->name('client.update');
        Route::get('/client/{id}', 'destroy')->name('client.destroy');
        Route::get('/client/search', 'search')->name('client.search');
    });
});
