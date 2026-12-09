<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

Route::get('/', [
    PortfolioController::class,
    'home'
])->name('home');

Route::get('/tentang', [
    PortfolioController::class,
    'about'
])->name('about');

Route::get('/proyek', [
    PortfolioController::class,
    'projects'
])->name('projects');

Route::get('/kontak', [
    PortfolioController::class,
    'contact'
])->name('contact');

Route::post('/kontak', [
    PortfolioController::class,
    'sendMessage'
])
->middleware('throttle:5,1')
->name('contact.send');