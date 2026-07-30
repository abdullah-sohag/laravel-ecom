<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/post/{slug}', 'pages::single-post')->name('single.post');
Route::livewire('/blogs', 'pages::blogs')->name('blogs');
Route::livewire('/tag', 'pages::admin.tags')->name('tags');