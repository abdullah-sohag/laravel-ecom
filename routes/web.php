<?php

use App\Http\Controllers\ControleFile;
use App\Http\Controllers\sendnotif;
use Illuminate\Support\Facades\Route;


Route::get('/save-fcm-token/{token}', [sendnotif::class,'savetoken']);
Route::get('/send-test-push', [sendnotif::class,'sendnotification']);




Route::prefix('/assets')->group(function(){
    Route::controller(ControleFile::class)->group(function(){
        Route::get('/{e?}','iageReturn')->name('img');
    });
});

Route::view('/offline', 'offline');

Route::livewire('/post/{slug}', 'pages::single-post')->name('single.post');
Route::livewire('/blogs', 'pages::blogs')->name('blogs');
Route::livewire('/tag', 'pages::admin.tags')->name('tags');

// shop
require __DIR__.'/shop/basic.php';

Route::get('/user', function () {
    return view('users.user');
})->name('user')->middleware(['auth']);

// basic auth
require __DIR__.'/authentication/basic.php';
// google auth
require __DIR__.'/authentication/google.php';
// mail
require __DIR__.'/mails/mail.php';

// user and admin
require __DIR__.'/authenticate/user.php';
require __DIR__.'/authenticate/admin.php';


Route::fallback(function () {
    return 'Request not found';
})->name('backto');
