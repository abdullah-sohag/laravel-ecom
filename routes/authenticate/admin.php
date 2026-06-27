<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/admin', 'pages::admin.dashboard')->name('admin');
Route::livewire('/admin/product-category', 'pages::admin.ecom.category')->name('category');
Route::livewire('/admin/brand', 'pages::admin.ecom.brand')->name('brand');
Route::livewire('/admin/class', 'pages::admin.ecom.classification')->name('class');
Route::livewire('/admin/product', 'pages::admin.ecom.product')->name('product');
Route::livewire('/admin/product/{id}', 'pages::admin.ecom.product_single')->name('product.single');
Route::livewire('/admin/on-sale', 'pages::admin.ecom.on_sale')->name('on.sale');
Route::livewire('/admin/coupon', 'pages::admin.ecom.coupon_set')->name('coupon.set');
Route::livewire('/admin/service-area', 'pages::admin.ecom.service_area')->name('service.area');
Route::livewire('/admin/service-area-state/{id}', 'pages::admin.ecom.service_area_state')->name('service.area.state');
Route::livewire('/admin/shippings/{id}', 'pages::admin.ecom.shipping')->name('shippings');

Route::livewire('/admin/orders', 'pages::admin.ecom.orde_list')->name('orders');
Route::livewire('/admin/orders-details/{uid}', 'pages::admin.ecom.orde_details')->name('orders.details');

Route::livewire('/admin/slider-banner', 'pages::admin.appearance.slide_baner')->name('slider.baner');
Route::livewire('/admin/promotion-banner', 'pages::admin.appearance.promotion_baner')->name('promotion.baner');
Route::livewire('/admin/footer-images', 'pages::admin.appearance.footer.gallery_images')->name('footer.gallery');
Route::livewire('/admin/footer-contacts', 'pages::admin.appearance.footer.contacts')->name('footer.contact');

Route::livewire('/admin/mail-configure', 'pages::admin.site_option.mail_settings')->name('admin.mailconfigure');
Route::livewire('/admin/google-auth', 'pages::admin.site_option.google_auth')->name('google.auth');
Route::livewire('/admin/ssl_commerce', 'pages::admin.site_option.sslcomerce')->name('sslc');
Route::livewire('/admin/mailchimp', 'pages::admin.site_option.mailchimp')->name('mailchimp');

Route::livewire('/admin/blog/category', 'pages::admin.blogs.category')->name('post.category');
Route::livewire('/admin/blog/posts', 'pages::admin.blogs.posts')->name('post.list');
Route::livewire('/admin/blog/write-posts/{uid?}', 'pages::admin.blogs.write_post')->name('write.list');
