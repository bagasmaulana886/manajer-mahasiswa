<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\BudgetCycleController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\ExpenseController;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\TaskController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth', ['register' => false])->name('login');
    Route::view('/register', 'auth', ['register' => true])->name('register');
    Route::middleware('throttle:8,1')->group(function () {
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/register', [AuthController::class, 'register']);
    });
});
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, '__invoke'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/cycles/create', [BudgetCycleController::class, 'create'])->name('cycles.create');
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/cycles', [BudgetCycleController::class, 'index'])->name('cycles.index');
    Route::post('/cycles', [BudgetCycleController::class, 'store'])->name('cycles.store');
    Route::get('/cycles/{cycle}', [BudgetCycleController::class, 'show'])->name('cycles.show');
    Route::post('/cycles/{cycle}/close', [BudgetCycleController::class, 'close'])->name('cycles.close');
    Route::post('/cycles/{cycle}/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggleStatus'])->name('tasks.toggle');
    Route::delete('/tasks/{task}',[TaskController::class, 'destroy'])->name('tasks.destroy');
});
