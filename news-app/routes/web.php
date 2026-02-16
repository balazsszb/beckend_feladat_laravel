<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Mail;
use App\Mail\DemoMail;

Route::get('/', function () {
    return redirect()->route('news.index');
});


Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/news', [NewsController::class, 'index'])->name('news.index');

Route::middleware(['auth'])->group(function () {

    Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');
    Route::post('/news', [NewsController::class, 'store'])->name('news.store');

    Route::get('/news/{id}/edit', [NewsController::class, 'edit'])->name('news.edit');
    Route::put('/news/{id}', [NewsController::class, 'update'])->name('news.update');

    Route::delete('/news/{id}', [NewsController::class, 'destroy'])->name('news.destroy');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/send-mail', function () {
        $mailData = [
            'title' => 'Szia! Ez egy level.',
            'body' => 'Nagyon szep level.'
        ];

        Mail::to('teszt@example.com')->send(new DemoMail($mailData));

        return 'Az e-mail elküldve!';
    })->name('mail.send');
});


Route::get('/news/{id}', [NewsController::class, 'show'])->name('news.show');
