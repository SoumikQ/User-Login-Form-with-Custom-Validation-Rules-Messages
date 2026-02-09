<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserFormController;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

Route::view('user', 'userform');

Route::post('userform',[UserFormController::class, 'addUser']);