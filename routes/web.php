<?php

use App\Http\Controllers\Api\LegalController;
use App\Http\Controllers\RootController;
use Illuminate\Support\Facades\Route;

// Lite: la API no sirve páginas; la raíz solo responde quién es.
Route::get('/', RootController::class);

// Textos legales públicos (liga para Google Play y para compartir).
Route::get('/privacidad', [LegalController::class, 'page'])->defaults('doc', 'privacidad');
Route::get('/terminos', [LegalController::class, 'page'])->defaults('doc', 'terminos');
