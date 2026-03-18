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

    <livewire:utility.admin.side_options title='Ecommerce' icon='setting.svg' :items="[ ['name'=>'Ecommerce', 'options'=>[['category','Category'],['brand','Brand'],['product','Product'],['on.sale','On Sale'],['coupon.set','Coupon']]] ]" />

    <hr class="hr-line text-white-50">

    <livewire:utility.admin.side_options title="Configaration" icon="controle.svg" :items="[ ['name'=>'Appearance', 'options'=>[['slider.baner','Baner'],['promotion.baner','Promotions']]] ]" />



</div>