<?php

use App\Http\Controllers\PublicQuiz\QuizEntryController;
use Illuminate\Support\Facades\Route;

Route::get('/q/{slug}', [QuizEntryController::class, 'show'])->name('quiz.entry');
