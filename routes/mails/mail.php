<?php

use App\Http\Controllers\mailController;
use Illuminate\Support\Facades\Route;

Route::get('/send-mail',[mailController::class,'sendEmail']);