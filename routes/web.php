<?php
use App\Http\Controllers\{AppartementController, AuthController, LocataireController, PaiementController, TableauController};
use Illuminate\Support\Facades\Route;

#Route::view('/login', 'login')->name('login');
#Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

#Route::middleware('auth')->group(function () {
    Route::get('/', TableauController::class);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/appartements', [AppartementController::class, 'index']);
    Route::post('/appartements', [AppartementController::class, 'store']);
    Route::get('/locataires', [LocataireController::class, 'index']);
    Route::post('/locataires', [LocataireController::class, 'store']);
    Route::patch('/locataires/{locataire}/sortie', [LocataireController::class, 'sortie']);
    Route::get('/paiements', [PaiementController::class, 'index']);
    Route::post('/paiements', [PaiementController::class, 'store']);
    Route::delete('/paiements/{paiement}', [PaiementController::class, 'destroy']);
#});
