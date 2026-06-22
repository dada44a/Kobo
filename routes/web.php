<?php

use App\Http\Controllers\BoxDashboardController;
use App\Http\Middleware\EnsureBoxSubdomain;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Index');
});


Route::domain('box.localhost')->group(function(){
    Route::get('/',[BoxDashboardController::class,'index']);
    Route::get('/workspace',[BoxDashboardController::class,'workspace']);
    Route::get('/stories/create',[BoxDashboardController::class,'createStory']);
    Route::get('/promote',[BoxDashboardController::class,'promote']);
});


