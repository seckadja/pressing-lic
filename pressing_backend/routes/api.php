<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\TicketController;
use Illuminate\Support\Facades\Route;

// --- Authentification ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // --- Catalogue de services : consultable par tous les utilisateurs connectés ---
    Route::get('/services', [ServiceController::class, 'index']);
    Route::get('/services/{service}', [ServiceController::class, 'show']);

    // --- Tickets côté client ---
    Route::get('/mes-commandes', [TicketController::class, 'mesCommandes']);
    Route::post('/tickets', [TicketController::class, 'store']);
    Route::get('/tickets/{ticket}', [TicketController::class, 'show']);

    // --- Réservé au gestionnaire ---
    Route::middleware('role:gestionnaire')->group(function () {
        Route::post('/services', [ServiceController::class, 'store']);
        Route::put('/services/{service}', [ServiceController::class, 'update']);
        Route::patch('/services/{service}/archiver', [ServiceController::class, 'archiver']);
        Route::delete('/services/{service}', [ServiceController::class, 'destroy']);

        Route::get('/tickets', [TicketController::class, 'index']);
        Route::patch('/tickets/{ticket}/statut', [TicketController::class, 'changerStatut']);
        Route::patch('/tickets/{ticket}/annuler', [TicketController::class, 'annuler']);

       
    });
});
