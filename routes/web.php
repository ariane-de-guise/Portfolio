<?php

use App\Http\Controllers\ProjetController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'accueil')->name('accueil');
Route::get('/projets/{slug}', ProjetController::class)->name('projets.show');
Route::view('/a-propos', 'a-propos')->name('a-propos');
