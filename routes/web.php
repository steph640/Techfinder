<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\web\CompetenceController;
use App\Http\Controllers\web\UtilisateurController;
use App\Http\Controllers\web\InterventionController;
use App\Http\Controllers\web\UserCompetenceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Routes pour les compétences
Route::get('/web/competences', [CompetenceController::class, 'index']);
Route::get('/web/competences/create', [CompetenceController::class, 'create']);
Route::post('/web/competences', [CompetenceController::class, 'store']);
Route::get('/web/competences/{code_comp}/edit', [CompetenceController::class, 'edit']);
Route::put('/web/competences/{code_comp}', [CompetenceController::class, 'update']);
Route::delete('/web/competences/{code_comp}', [CompetenceController::class, 'destroy']);

// Routes pour les utilisateurs
Route::get('/web/utilisateurs', [UtilisateurController::class, 'index']);
Route::get('/web/utilisateurs/create', [UtilisateurController::class, 'create']);
Route::post('/web/utilisateurs', [UtilisateurController::class, 'store']);
Route::get('/web/utilisateurs/{code_user}/edit', [UtilisateurController::class, 'edit']);
Route::put('/web/utilisateurs/{code_user}', [UtilisateurController::class, 'update']);
Route::delete('/web/utilisateurs/{code_user}', [UtilisateurController::class, 'destroy']);

//Routes pour les interventions
Route::get('/web/interventions', [InterventionController::class, 'index']);
Route::get('/web/interventions/create', [InterventionController::class, 'create']);
Route::post('/web/interventions', [InterventionController::class, 'store']);
Route::get('/web/interventions/{code_int}/edit', [InterventionController::class, 'edit']);
Route::put('/web/interventions/{code_int}', [InterventionController::class, 'update']);
Route::delete('/web/interventions/{code_int}', [InterventionController::class, 'destroy']);

//Routes pour les usercompetences
Route::get('/web/usercompetences', [UserCompetenceController::class, 'index']);
Route::post('/web/usercompetences', [UserCompetenceController::class, 'store']);
Route::delete('/web/usercompetences/{userCompetence}', [UserCompetenceController::class, 'destroy']);


