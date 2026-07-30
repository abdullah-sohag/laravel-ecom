<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home')->name('home');
Route::livewire('/shop', 'pages::shop')->name('shop');
Route::livewire('/product-details/{slug}/{p_sku?}', 'pages::single_product')->name('product.details');
Route::livewire('/shopping-cart', 'pages::shopping-cart')->name('shopping.cart');
Route::livewire('/wishlist', 'pages::wishlist')->name('wishlist');
Route::livewire('/checkout', 'pages::checkout')->name('checkout');
Route::livewire('/thenkyou', 'pages::thenkyou')->name('thenkyou');
Route::livewire('/category/{slug}', 'pages::products_in_category')->name('category.product');