<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/user-order', 'pages::user_order')->name('user.order');
Route::livewire('/user-order-details/{id}', 'pages::user_order_details')->name('user.order.details');
Route::livewire('/product-review/{product_id}/{order_item_id}', 'pages::product_review')->name('product.review');