<?php

use Illuminate\Support\Facades\Route;


Route::livewire('/', 'pages::home')->name('home');
Route::livewire('/shop', 'pages::shop')->name('shop');