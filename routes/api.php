<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EntrepriseController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\TacheController;
use App\Http\Controllers\DepenseController;
use App\Http\Controllers\DevisController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\DashboardController;

// ── AUTH PUBLIC ────────────────────────
Route::post('/login', [AuthController::class, 'login']);

// ── PDF PUBLIC ─────────────────────────
Route::get('/devis/{id}/pdf',    [DevisController::class,   'exportPdf']);
Route::get('/factures/{id}/pdf', [FactureController::class, 'exportPdf']);

// ── ROUTES PROTÉGÉES ───────────────────
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout',          [AuthController::class, 'logout']);
    Route::get('/me',               [AuthController::class, 'me']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    // Utilisateurs (admin)
    Route::get('/users',         [AuthController::class, 'index']);
    Route::post('/users',        [AuthController::class, 'store']);
    Route::delete('/users/{id}', [AuthController::class, 'destroy']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Entreprise
    Route::get('/entreprise',  [EntrepriseController::class, 'index']);
    Route::post('/entreprise', [EntrepriseController::class, 'store']);

    // CRUD
    Route::apiResource('clients',  ClientController::class);
    Route::apiResource('projets',  ProjetController::class);
    Route::apiResource('taches',   TacheController::class);
    Route::apiResource('depenses', DepenseController::class);
    Route::apiResource('devis',    DevisController::class);
    Route::apiResource('factures', FactureController::class);
});