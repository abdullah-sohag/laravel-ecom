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

    <livewire:utility.admin.side_options title='Ecommerce' :items="[ ['name'=>'Ecommerce', 'icon'=>'setting.svg', 'options'=>[['orders','Order List'],['category','Category'],['brand','Brand'],['class','Classification'],['product','Product'],['on.sale','On Sale'],['coupon.set','Coupon'],['service.area','Servce Area']]] ]" />
        
    <hr class="hr-line text-white-50">
        
    <livewire:utility.admin.side_options title="Configaration"  :items="[ ['name'=>'Appearance', 'icon'=>'controle.svg', 'options'=>[['slider.baner','Baner'],['promotion.baner','Promotions'],['footer.gallery','Footer Images'],['footer.contact','Footer Contacts']]],['name'=>'Site Options', 'icon'=>'controle.svg', 'options'=>[['admin.mailconfigure','Mail'],['google.auth','Google Auth'],['stripe','Stripe'],['mailchimp','Mailchimp']]] ]" />
        
    <hr class="hr-line text-white-50">

    <livewire:utility.admin.side_options title="Blog"  :items="[ ['name'=>'Posts', 'icon'=>'controle.svg', 'options'=>[ ['post.category','Category'],['tags','Tag'],['post.list','Posts'] ]] ]" />
    
    

</div>