<?php

use App\Http\Controllers\ControleFile;
use App\Http\Controllers\jenarate_pdf;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\uniqueUid;
use Illuminate\Support\Facades\Route;





Route::prefix('/assets')->group(function(){
    Route::controller(ControleFile::class)->group(function(){
        Route::get('/{e?}','iageReturn')->name('img');
    });
});

Route::get('unique-user/{id?}',[uniqueUid::class, 'getuid'])->name('uniqueUser');


// payment
Route::match(['GET', 'POST'], '/payment/success', [PaymentController::class, 'success'])->name('payment.success');
Route::match(['GET', 'POST'], '/payment/fail', [PaymentController::class, 'fail'])->name('payment.fail');
Route::match(['GET', 'POST'], '/payment/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');
Route::post('/payment/ipn', [PaymentController::class, 'ipn'])->name('payment.ipn');

// pdf
Route::get('/invoice/{id}',[jenarate_pdf::class, 'invoice_pdf'])->name('order-invoice');


Route::view('/offline', 'offline');



// shop
require __DIR__.'/shop/index.php';

// blog
require __DIR__.'/blog/index.php';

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
    return view('404');
})->name('backto');
