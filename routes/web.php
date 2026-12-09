<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\LangueController;
use App\Http\Controllers\ProjetController;
use App\Http\Middleware\ChoisirLangue;
use Illuminate\Support\Facades\Route;

Route::get('/', AccueilController::class)->name('accueil');
Route::get('/projets/{slug}', ProjetController::class)->name('projets.show');
Route::view('/a-propos', 'a-propos')->name('a-propos');
Route::get('/langue/{langue}', LangueController::class)->whereIn('langue', ChoisirLangue::LANGUES)->name('langue');
