<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MonthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\HistoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
| ⚠️ Le dashboard DOIT passer par le controller pour envoyer $month, $categories, etc.
*/
Route::get('/dashboard', [MonthController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Month & Salary
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/month/create', [MonthController::class, 'create'])->name('month.create');
    Route::post('/month/store', [MonthController::class, 'store'])->name('month.store');
});

/*
|--------------------------------------------------------------------------
| Categories
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Liste et création des catégories pour un mois
    Route::get('/month/{id}/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/month/{id}/categories', [CategoryController::class, 'store'])->name('categories.store');

    // Actions sur une catégorie
    Route::post('/category/{id}/add-to-savings', [CategoryController::class, 'addToSavings'])
        ->name('categories.addToSavings');

    Route::post('/category/{id}/mark-debt', [CategoryController::class, 'markDebt'])
        ->name('categories.markDebt');
});

/*
|--------------------------------------------------------------------------
| Expenses
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/category/{id}/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/category/{id}/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
});



Route::middleware('auth')->group(function () {

    Route::get('/category/{id}/expenses/create',
        [ExpenseController::class,'create']
    )->name('expenses.create');

    Route::post('/category/{id}/expenses',
        [ExpenseController::class,'store']
    )->name('expenses.store');

    Route::get('/expense/{id}/edit',
        [ExpenseController::class,'edit']
    )->name('expenses.edit');

    Route::put('/expense/{id}',
        [ExpenseController::class,'update']
    )->name('expenses.update');

    Route::delete('/expense/{id}',
        [ExpenseController::class,'destroy']
    )->name('expenses.destroy');

});


/*
|--------------------------------------------------------------------------
| Catégories
|--------------------------------------------------------------------------
*/

Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])
    ->name('categories.edit');

Route::put('/categories/{category}', [CategoryController::class, 'update'])
    ->name('categories.update');

Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
    ->name('categories.destroy');

    Route::middleware('auth')->group(function () {
    Route::get('/expenses/{id}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
    Route::put('/expenses/{id}', [ExpenseController::class, 'update'])->name('expenses.update');
    Route::delete('/expenses/{id}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
});
Route::middleware('auth')->group(function () {
    Route::get('/history', [MonthController::class, 'history'])->name('months.history');
    Route::post('/history/search', [MonthController::class, 'search'])->name('months.search');
});
Route::middleware('auth')->group(function () {
    Route::post('/savings/{month}/correct', [MonthController::class, 'correctSavings'])->name('months.correctSavings');
});
// Modifier l'épargne d'un mois
Route::middleware('auth')->group(function () {
    Route::get('/month/{id}/edit-savings', [MonthController::class, 'editSavings'])->name('months.editSavings');
    Route::post('/month/{id}/update-savings', [MonthController::class, 'updateSavings'])->name('months.updateSavings');
});
// web.php



Route::middleware('auth')->group(function () {
    // Lister toutes les dépenses d'un mois
    Route::get('/month/{id}/expenses', [ExpenseController::class, 'index'])
        ->name('expenses.index');
});


Route::middleware('auth')->group(function () {
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
});

/*
|--------------------------------------------------------------------------
| Auth routes (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
