<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SkController;
use App\Http\Controllers\LydcController;
use App\Http\Controllers\LydoController;

Route::get('/', function () {
    return view('auth.index');
});

Route::prefix('sk')->group(function () {
    Route::get('/', [SkController::class, 'index'])->name('sk.home');
    Route::get('/myProjects', [SkController::class, 'myProjects']);
    Route::get('/createProjects', [SkController::class, 'createProjects']);
    Route::get('/reports', [SkController::class, 'reports']);
    Route::get('/documents', [SkController::class, 'documents']);
    Route::get('/notifications', [SkController::class, 'notifications']);
    Route::get('/profile', [SkController::class, 'profile']);
});

Route::prefix('lydc')->group(function () {
    Route::get('/', [LydcController::class, 'index'])->name('lydc.home');
    Route::get('/evaluationQueues', [LydcController::class, 'evaluationQueues'])->name('lydc.evaluationQueues');
    Route::get('/evaluationQueueReviews', [LydcController::class, 'evaluationQueueReviews'])->name('lydc.evaluationQueueReviews');
    Route::get('/evaluatedProjects', [LydcController::class, 'evaluatedProjects'])->name('lydc.evaluatedProjects');
    Route::get('/reports', [LydcController::class, 'reports'])->name('lydc.reports');
    Route::get('/notifications', [LydcController::class, 'notifications'])->name('lydc.notifications');
    Route::get('/profile', [LydcController::class, 'profile'])->name('lydc.profile');
});


Route::prefix('lydo')->group(function () {
    Route::get('/', [LydoController::class, 'index'])->name('lydo.home');
    Route::get('/reviewQueue', [LydoController::class, 'reviewQueue'])->name('lydo.reviewQueue');
    Route::get('/allProjects', [LydoController::class, 'allProjects'])->name('lydo.allProjects');
    Route::get('/barangays', [LydoController::class, 'barangays'])->name('lydo.barangays');
    Route::get('/reports', [LydoController::class, 'reports'])->name('lydo.reports');
    Route::get('/notifications', [LydoController::class, 'notifications'])->name('lydo.notifications');
    Route::get('/profile', [LydoController::class, 'profile'])->name('lydo.profile');
    Route::get('/userManagement', [LydoController::class, 'userManagement'])->name('lydo.userManagement');
});

