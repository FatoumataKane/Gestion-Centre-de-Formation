<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CohorteController;
use App\Http\Controllers\Api\ClasseController;
use App\Http\Controllers\Api\ModuleController;
use App\Http\Controllers\Api\BriefController;
use App\Http\Controllers\Api\TravauxController;
use App\Http\Controllers\Api\EvaluationController;
use App\Http\Controllers\Api\RessourceController;
use App\Http\Controllers\Api\ConversationController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\NotificationController;

// Auth
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Seul un admin peut gérer les utilisateurs
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('users', UserController::class);
    });
    Route::middleware(['auth:sanctum', 'role:admin,responsable'])->group(function () {
    Route::apiResource('cohortes', CohorteController::class);
    Route::apiResource('classes', ClasseController::class);
});
Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('modules', ModuleController::class);
    Route::apiResource('briefs', BriefController::class);
});
Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('travaux', TravauxController::class);
});
Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('evaluations', EvaluationController::class);
});
Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('ressources', RessourceController::class);
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('conversations', ConversationController::class)->only(['index','store','show']);
    Route::get('conversations/{id}/messages', [MessageController::class, 'index']);
    Route::post('conversations/{id}/messages', [MessageController::class, 'store']);
    Route::get('notifications', [NotificationController::class, 'index']);
    Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead']);
});

});
