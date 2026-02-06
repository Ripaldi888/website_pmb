<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Backsite\DashboardController;
use App\Http\Controllers\Backsite\QuizController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/home', function () {
    return view('home');
});
Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/about', function () {
    return view('about');
});


Route::get('/visimisi', function () {
    return view('visimisi');
});


Route::get('/facilities', function () {
    return view('facilities');
});

Route::get('/admission', function () {
    return view('admission');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::get('/exam', [DashboardController::class, 'readyExam'])->name('ready.exam');

        // quiz
        Route::get('/quiz', [QuizController::class, 'startQuiz'])->name('quiz');
        Route::get('/quiz/{id}', [QuizController::class, 'show'])->name('quiz.show');
        Route::post('/quiz/{id}/answer', [QuizController::class, 'storeAnswer'])->name('quiz.store');
        Route::get('/result', [QuizController::class, 'index'])->name('quiz.result');
        Route::get('/result/{id}', [QuizController::class, 'resultQuiz'])->name('quiz.results');
        Route::get('/quiz/previous/{id}', [QuizController::class, 'previousQuestion'])->name('quiz.previous');
        
        



    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

});

require __DIR__.'/auth.php';
