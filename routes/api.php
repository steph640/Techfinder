<?php

use App\Http\Controllers\CompetenceController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\UserCompetenceController;
use App\Http\Controllers\AuthController;

// Public authentication routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Public routes (read-only)
Route::get('/competences/search', [CompetenceController::class, 'search']);
Route::get('/competences', [CompetenceController::class, 'index']);
Route::get('/competences/{competence}', [CompetenceController::class, 'show']);

Route::get('/utilisateurs', [UtilisateurController::class, 'index']);
Route::get('/utilisateurs/{utilisateur}', [UtilisateurController::class, 'show']);

Route::get('/interventions', [InterventionController::class, 'index']);
Route::get('/interventions/{intervention}', [InterventionController::class, 'show']);

Route::get('/user-competences', [UserCompetenceController::class, 'index']);
Route::get('/user-competences/{userCompetence}', [UserCompetenceController::class, 'show']);

// Protected routes (write operations)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/competences', [CompetenceController::class, 'store']);
    Route::put('/competences/{competence}', [CompetenceController::class, 'update']);
    Route::patch('/competences/{competence}', [CompetenceController::class, 'update']);
    Route::delete('/competences/{competence}', [CompetenceController::class, 'destroy']);

    Route::post('/utilisateurs', [UtilisateurController::class, 'store']);
    Route::put('/utilisateurs/{utilisateur}', [UtilisateurController::class, 'update']);
    Route::patch('/utilisateurs/{utilisateur}', [UtilisateurController::class, 'update']);
    Route::delete('/utilisateurs/{utilisateur}', [UtilisateurController::class, 'destroy']);

    Route::post('/interventions', [InterventionController::class, 'store']);
    Route::put('/interventions/{intervention}', [InterventionController::class, 'update']);
    Route::patch('/interventions/{intervention}', [InterventionController::class, 'update']);
    Route::delete('/interventions/{intervention}', [InterventionController::class, 'destroy']);

    Route::post('/user-competences', [UserCompetenceController::class, 'store']);
    Route::put('/user-competences/{userCompetence}', [UserCompetenceController::class, 'update']);
    Route::patch('/user-competences/{userCompetence}', [UserCompetenceController::class, 'update']);
    Route::delete('/user-competences/{userCompetence}', [UserCompetenceController::class, 'destroy']);
});
