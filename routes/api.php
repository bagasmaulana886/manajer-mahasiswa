<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BudgetCycleController;
use App\Http\Controllers\Api\V1\ExpenseController;
use App\Http\Controllers\Api\V1\TaskController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::middleware('throttle:8,1')->group(function () {
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/register', [AuthController::class, 'register']);
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
        Route::get('/cycles', [BudgetCycleController::class, 'index'])->name('api.cycles.index');
        Route::post('/cycles', [BudgetCycleController::class, 'store'])->name('api.cycles.store');
        Route::get('/cycles/{cycle}', [BudgetCycleController::class, 'show'])->name('api.cycles.show');
        Route::post('/cycles/{cycle}/close', [BudgetCycleController::class, 'close'])->name('api.cycles.close');
        Route::post('/cycles/{cycle}/expenses', [ExpenseController::class, 'store'])->name('api.expenses.store');
        Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('api.expenses.update');
        Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('api.expenses.destroy');
        Route::get('/tasks', [TaskController::class, 'index'])->name('api.tasks.index');
        Route::post('/tasks', [TaskController::class, 'store'])->name('api.tasks.store');
        Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('api.tasks.update');
        Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggleStatus'])->name('api.tasks.toggle');
        Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('api.tasks.destroy');
    });
});
