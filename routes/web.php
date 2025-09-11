<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\QuizController;
use App\Http\Controllers\RoomController;

Route::get('/', function () {
    return view('welcome');
});

\Illuminate\Support\Facades\Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::middleware('auth')->group(function () {
    Route::get('/quizzes', [QuizController::class::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/create', [QuizController::class, 'create'])->name('quizzes.create');
    Route::post('/quizzes', [QuizController::class, 'store'])->name('quizzes.store');
    Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::get('/quizzes/{quiz}/play', [QuizController::class, 'play'])->name('quizzes.play');
    Route::post('/quizzes/{quiz}/answer', [QuizController::class, 'answer'])->name('quizzes.answer');

    // Multiplayer
    Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');  // Create room for quiz
    Route::get('/rooms/{roomCode}/join', [RoomController::class, 'join'])->name('rooms.join');
    Route::get('/rooms/{roomCode}/play', [RoomController::class, 'play'])->name('rooms.play');
    Route::post('/rooms/{roomCode}/start', [RoomController::class, 'start'])->name('rooms.start');
});
