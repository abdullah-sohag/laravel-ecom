<?php

use App\Http\Controllers\ControleFile;
use Illuminate\Support\Facades\Route;

Route::prefix('/assets')->group(function(){
    Route::controller(ControleFile::class)->group(function(){
        Route::get('/{e?}','iageReturn')->name('img');
    });
});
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
Route::livewire('/admin', 'pages::admin.dashboard')->name('admin');
Route::livewire('/admin/product-category', 'pages::admin.ecom.category')->name('category');
Route::livewire('/admin/brand', 'pages::admin.ecom.brand')->name('brand');
Route::livewire('/admin/product', 'pages::admin.ecom.product')->name('product');
Route::livewire('/admin/product/{id}', 'pages::admin.ecom.product_single')->name('product.single');

// Route::livewire('/admin/configure/mail', 'pages::admin.configure.mail')->name('configure.mail');

Route::fallback(function () {
    return 'Request not found';
});
