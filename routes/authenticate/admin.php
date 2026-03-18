<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/admin', 'pages::admin.dashboard')->name('admin');
Route::livewire('/admin/product-category', 'pages::admin.ecom.category')->name('category');
Route::livewire('/admin/brand', 'pages::admin.ecom.brand')->name('brand');
Route::livewire('/admin/product', 'pages::admin.ecom.product')->name('product');
Route::livewire('/admin/product/{id}', 'pages::admin.ecom.product_single')->name('product.single');
Route::livewire('/admin/on-sale', 'pages::admin.ecom.on_sale')->name('on.sale');
Route::livewire('/admin/coupon', 'pages::admin.ecom.coupon_set')->name('coupon.set');

Route::livewire('/admin/slider-banner', 'pages::admin.appearance.slide_baner')->name('slider.baner');
Route::livewire('/admin/promotion-banner', 'pages::admin.appearance.promotion_baner')->name('promotion.baner');
