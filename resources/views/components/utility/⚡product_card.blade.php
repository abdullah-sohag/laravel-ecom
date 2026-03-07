<?php

use Livewire\Component;
use Livewire\Attributes\Lazy;

use App\Models\Product_attribute;
use App\Models\Product_attribute_sku;

new class extends Component
{
    

    public $id;
    public $img;
    public $brand;
    public $name;
    public $sku;
    public $product_link;    

    #[Computed]
    public function size(){
        $sizeId = Product_attribute::where("product_id",$this->id)->where('name','size')->get('id');
        
        if (count($sizeId)) {
            return Product_attribute_sku::where("product_attribute_id",$sizeId[0]['id'])?->distinct()->pluck('value');
           
        }else{
            return [];
        }
               
    }

    #[Computed]
    public function color(){
        $colorId = Product_attribute::where("product_id",$this->id)->where('name','color')->get('id');
        
        if (count($colorId)) {
            return Product_attribute_sku::where("product_attribute_id",$colorId[0]['id'])?->distinct()->pluck('value');
           
        }else{
            return [];
        }
               
    }

   
    
    

    
};
?>

<div class="col-6 col-md-4 col-xl-3">
    
    @island(lazy:true)
        @placeholder
            <h1>lod...</h1>
        @endplaceholder
    <div class="product_card">
        <div class="card_img position-relative">
            <img class="img-full" src="{{$this->img}}" alt="{{$name}}" />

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

                @foreach ($this->size() as $item)
                    <span class="pointer kodchasan-bold fs-16 accent-bg py-1 px-2 rounded text-uppercase" wire:key='{{$loop->index}}'>
                        {{$item}} </span>
                @endforeach

            </div>
            @if ($this->brand)
                <a href="#"
                    class="product_brand_title text-uppercase kodchasan-medium fs-18 d-block un-link primary-color text-center py-1">{{$brand?->brand}}
                </a>
            @endif

            <h3 class="product_title">
                <a href="{{$product_link}}"
                    class="d-block un-link primary-color text-center kodchasan-bold h3 fs-20">{{$this->name}}</a>
            </h3>

            @if ($sku)
                <div class="product_prices center-flex gap-3">
                    @if ($sku->first()?->regular_price)
                        <span 
                        @if ($sku->first()?->sales_price)
                            class="text-decoration-line-through kodchasan-medium"
                        @else
                            class=" kodchasan-medium"
                        @endif
                        >TK {{$sku->first()?->regular_price}}</span>
                    @endif
                    @if ($sku->first()?->sales_price)
                        <span class="accent-color kodchasan-medium">TK {{$sku->first()?->sales_price}}</span>
                    @endif 
                </div>
            @endif

            <div class="action_buttons center-flex py-2">
                <a class="un-link primary-color py-2 px-3 bg-info kodchasan-bold text-uppercase d-inline-block"
                    href="{{$product_link}}">shop
                    now</a>
            </div>

            <div class="product_colors center-flex gap-2">
                
                @foreach ($this->color() as $item)
                
                    <span class="Product_colors d-inline-block rounded-circle pointer" style="background-color: {{$item}};"
                        wire:key='{{$loop->index}}'></span>
                @endforeach

            </div>
        </div>
    </div>
    @endisland
</div>
