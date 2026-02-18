<?php

use Livewire\Component;



new class extends Component
{
    public $img = '';
    public $name = '';
    public $brand = '';
    public $size = [];
    public $product_link = '';
    public $regular_price = '';
    public $sales_price = '';
    public $color = [];

    public function mount($size = [],$color=[]){
        $this->size = $size;
        $this->color = $color;
    }

    
};
?>

<div class="product_card">
    <div class="card_img position-relative">
        <img class="img-full" src="{{$img}}" alt="{{$name}}" />

        <span class="heart_iocn d-inline-block pointer position-absolute">
            <svg width="100%" height="100%" viewBox="0 0 512 512">
                <path
                    d="M352.92,80C288,80,256,144,256,144s-32-64-96.92-64C106.32,80,64.54,124.14,64,176.81c-1.1,109.33,86.73,187.08,183,252.42a16,16,0,0,0,18,0c96.26-65.34,184.09-143.09,183-252.42C447.46,124.14,405.68,80,352.92,80Z"
                    style="
                                fill: none;
                                stroke: var(--accent-color);
                                stroke-linecap: round;
                                stroke-linejoin: round;
                                stroke-width: 32px;
                              " />
            </svg>
        </span>
    </div>

    <div class="card_details">
        <div class="product_size center-flex gap-2 py-1">
            @foreach ($size as $item)                
            <span class="pointer kodchasan-bold fs-16 accent-bg py-1 px-2 rounded" wire:key='{{$loop->index}}'> {{$item}} </span>
            @endforeach
            
        </div>

        <a href="#"
            class="product_brand_title text-uppercase kodchasan-medium fs-18 d-block un-link primary-color text-center py-1">{{$brand}}</a>

        <h3 class="product_title">
            <a href="{{$product_link}}" class="d-block un-link primary-color text-center kodchasan-bold h3 fs-20">{{$name}}</a>
        </h3>

        <div class="product_prices center-flex gap-3">
            <span class="text-decoration-line-through">TK {{$regular_price}}</span>
            <span class="accent-color">TK {{$sales_price}}</span>
        </div>

        <div class="action_buttons center-flex py-2">
            <a class="un-link primary-color py-2 px-3 bg-info kodchasan-bold text-uppercase d-inline-block" href="{{$product_link}}">shop
                now</a>
        </div>

        <div class="product_colors center-flex gap-2">
            @foreach ($color as $item)            
            <span class="Product_colors d-inline-block rounded-circle pointer" style="background-color: {{$item}};" wire:key='{{$loop->index}}'></span>
            @endforeach
            
        </div>
    </div>
</div>

<style>
    /* card */
    .product_card {
    max-width: 295px;
    
    }
    
    .card_img {
    height: 250px;
    }
    
    .heart_iocn {
    width: 25px;
    height: 25px;
    right: 0;
    }
    
    .Product_colors {
    width: 15px;
    height: 15px;
    }
    
    /* -/ card */
</style>