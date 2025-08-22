<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home',[EController::class,'index']);
