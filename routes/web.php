<?php

use App\Http\Controllers\Admin\QuestionSetController;
use App\Http\Controllers\ProfileController;
use App\Models\QuestionSet;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/', fn() => redirect()->route('admin.sets.index'));
    Route::resource('sets', QuestionSetController::class)->parameters(['sets' => 'questionSet']);
    Route::post('sets/{questionSet}/toggle-status', [QuestionSetController::class, 'toggleStatus'])
         ->name('sets.toggle-status');
});

Route::get('/quiz/{questionSet}', function (QuestionSet $questionSet) {
    $questionSet->load('questions.options');
    return view('quiz.show', compact('questionSet'));
})->name('quiz.show');
