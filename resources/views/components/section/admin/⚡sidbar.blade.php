<?php

use Livewire\Component;

new class extends Component
{
    
};
?>

<div id="sidebar" class="col-3 col-md-4 col-lg-3 accent-bg pt-4">

    <div class="avater center-flex mt-2 border-bottom border-1 border-light pb-3">
        <div class=" profile-img sidebar-img overflow-hidden">
            <img class=" img-full rounded-circle" src="/img/undraw_profile.svg" alt="">
        </div>
    </div>

    <div
        class="page-icon center-flex flex-column flex-md-row mt-1 text-white border-bottom border-1 border-light pb-2 gap-md-2">
        <div class=" page-img sidebar-img overflow-hidden">
            <img class=" img-full rounded-circle overflow-hidden" src="/img/speedometer.svg" alt="">
        </div>
        <div class=" kodchasan-regular fs-16 fw-bold">Dashboard</div>
    </div>

    <livewire:utility.admin.side_options 
    title='Ecommerce' 
    :items="[ 
        [
            'name'=>'Ecommerce', 
            'icon'=>'setting.svg', 
            'options'=>[
                ['orders','Order List','admin'],
                ['category','Category','editor'],
                ['brand','Brand','editor'],
                ['class','Classification','editor'],
                ['product','Product','admin'],
                ['on.sale','On Sale','editor'],
                ['coupon.set','Coupon','editor'],
                ['service.area','Servce Area','editor'],
                ['notify','Notification','editor'],
                ]
            ]
         ]"
         />
        
    <hr class="hr-line text-white-50">
        
    <livewire:utility.admin.side_options 
    title="Configaration"  
    :items="[ 
                [
                    'name'=>'Appearance', 
                    'icon'=>'controle.svg', 
                    'options'=>[
                        ['basic.option','Basic','editor'],
                        ['slider.baner','Baner','editor'],
                        ['promotion.baner','Promotions','editor'],
                        ['footer.gallery','Footer Images','editor'],
                        ['footer.contact','Footer Contacts','editor'],
                        ]
                    ],
                [
                    'name'=>'Site Options', 
                    'icon'=>'controle.svg', 
                    'options'=>[
                        ['admin.mailconfigure','Mail','superAdmin'],
                        ['google.auth','Google Auth','superAdmin'],
                        ['sslc','SSL','superAdmin'],
                        ['mailchimp','Mailchimp','superAdmin'],
                        ['onesignal','Onesignal','superAdmin'],
                        ]
                ]
         ]" 
    />
        
    <hr class="hr-line text-white-50">

    <livewire:utility.admin.side_options 
    title="Blog"  
    :items="[
            [
                'name'=>'Posts', 
                'icon'=>'controle.svg', 
                'options'=>[ 
                    ['post.category','Category','editor'],
                    ['tags','Tag','editor'],
                    ['post.list','Posts','editor'],
                    ]
            ] 
         ]" 
    />
    
    

</div>