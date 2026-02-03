<?php

use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('admin');
});

Route::prefix('admin')->group(function () {
    Route::resource('projects', ProjectController::class)->scoped([
        'project' => 'slug',
    ]);
});
