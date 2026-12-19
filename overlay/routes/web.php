<?php
use Illuminate\Support\Facades\Route;

// Toutes les URLs non-API sont gérées par Vue Router
Route::view('/{any}', 'app')->where('any', '^(?!api).*$');
