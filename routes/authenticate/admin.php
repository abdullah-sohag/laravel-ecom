<?php

use Illuminate\Support\Facades\Route;

route::middleware(['auth','verified','can:admin'])->prefix('/admin')->group(function(){

    Route::livewire('/', 'pages::admin.dashboard')->name('admin');

    route::middleware('can:editor')->group(function(){

        Route::livewire('/product-category', 'pages::admin.ecom.category')->name('category');
        Route::livewire('/brand', 'pages::admin.ecom.brand')->name('brand');
        Route::livewire('/class', 'pages::admin.ecom.classification')->name('class');
        Route::livewire('/on-sale', 'pages::admin.ecom.on_sale')->name('on.sale');
        Route::livewire('/coupon', 'pages::admin.ecom.coupon_set')->name('coupon.set');
        Route::livewire('/service-area', 'pages::admin.ecom.service_area')->name('service.area');
        Route::livewire('/service-area-state/{id}', 'pages::admin.ecom.service_area_state')->name('service.area.state');
        Route::livewire('/shippings/{id}', 'pages::admin.ecom.shipping')->name('shippings');

        Route::livewire('/slider-banner', 'pages::admin.appearance.slide_baner')->name('slider.baner');
        Route::livewire('/promotion-banner', 'pages::admin.appearance.promotion_baner')->name('promotion.baner');
        Route::livewire('/footer-images', 'pages::admin.appearance.footer.gallery_images')->name('footer.gallery');
        Route::livewire('/footer-contacts', 'pages::admin.appearance.footer.contacts')->name('footer.contact');
        Route::livewire('/basic-option', 'pages::admin.appearance.basic')->name('basic.option');


        Route::livewire('/blog/category', 'pages::admin.blogs.category')->name('post.category');
        Route::livewire('/blog/posts', 'pages::admin.blogs.posts')->name('post.list');
        Route::livewire('/blog/write-posts/{uid?}', 'pages::admin.blogs.write_post')->name('write.list');
    });

    Route::livewire('/product', 'pages::admin.ecom.product')->name('product');
    Route::livewire('/product/{id}', 'pages::admin.ecom.product_single')->name('product.single');
    
    Route::livewire('/orders', 'pages::admin.ecom.orde_list')->name('orders');
    Route::livewire('/orders-details/{uid}', 'pages::admin.ecom.orde_details')->name('orders.details');

    Route::livewire('/notification-sent', 'pages::admin.ecom.notification')->name('notify');
    
    route::middleware(['password.confirm','can:superAdmin'])->group(function(){
        Route::livewire('/mail-configure', 'pages::admin.site_option.mail_settings')->name('admin.mailconfigure');
        Route::livewire('/google-auth', 'pages::admin.site_option.google_auth')->name('google.auth');
        Route::livewire('/ssl_commerce', 'pages::admin.site_option.sslcomerce')->name('sslc');
        Route::livewire('/mailchimp', 'pages::admin.site_option.mailchimp')->name('mailchimp');
        Route::livewire('/onesignal-setup', 'pages::admin.site_option.onesignal')->name('onesignal');


    });
    

});

