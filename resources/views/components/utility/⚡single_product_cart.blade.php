<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use Carbon\Carbon;
use Soap\ShoppingCart\Facades\ShoppingCart;
use App\Models\Product_attribute;
use App\Models\Product_attribute_sku;
use App\Models\Sku;
use App\Models\Product;
use App\Models\on_sale;
use Livewire\Attributes\On;

new class extends Component
{
    public $id,$product, $isOnCart, $isOnWish;
    public $is_on_sale_date;
    public $is_on_sale_status;    

    public function order_Btn(){
        
        if (count($this->product->product2sku)==1) {
            ShoppingCart::add(
                [
                'id'=>$this->product->product2sku->first()->id,
                'name'=>$this->product->name,
                'qty'=>1,
                'price'=>($this->product->product2sku->first()->sales_price > 0 && $this->is_on_sale_date && $this->is_on_sale_status) ?
                $this->product->product2sku->first()->sales_price:$this->product->product2sku->first()->regular_price,
                'options'=>['product_id'=>$this->product->id,'slug'=>$this->product->slug,'sku'=>$this->product->product2sku->first()->SKU,'img'=>$this->product->img,'attr'=>[]],
                'weight'=>$this->product->product2sku->first()->weight
                
                ]
            );
            // $this->dispatch('cart-counter');
            return redirect()->route('checkout');
        }
    }

    #[On('cart_check-{id}')]
    public function checkCart(){
        $cart = ShoppingCart::instance('default');
        $this->isOnCart = $cart->search(function($cartItem,$rowId){return $cartItem->id == $this->product->product2sku->first()->id;})?->first()?->rowId;
    }
    
    public function addToCart($skuId){        
        $cart = ShoppingCart::instance('default');
        if (!$this->isOnCart) {
            $cart->add(
                [
                'id'=>$skuId,
                'name'=>$this->product->name,
                'qty'=>1,
                'price'=>($this->product->product2sku->first()->sales_price > 0 && $this->is_on_sale_date && $this->is_on_sale_status) ?
                $this->product->product2sku->first()->sales_price:$this->product->product2sku->first()->regular_price,
                'options'=>['product_id'=>$this->product->id,'slug'=>$this->product->slug,'sku'=>$this->product->product2sku->first()->SKU,'img'=>$this->product->img,'attr'=>[]],
                'weight'=>$this->product->product2sku->first()->weight
                
                ]
            );
        }
        $this->isOnCart = $cart->search(function($cartItem,$rowId){return $cartItem->id == $this->product->product2sku->first()->id;})->first()?->rowId;
        $this->dispatch('cart_check-'.$this->id);
        $this->dispatch('cart-counter');
    }

    public function removeCart($rid){
        ShoppingCart::instance('default')->remove($rid);
        $this->dispatch('cart_check-'.$this->id);
        $this->dispatch('cart-counter');
    }

    #[On('wish_check-{id}')]
    public function checkWish(){
        $wish = ShoppingCart::instance('wishlist');
        $hasItem = $wish->search(function($cartItem,$rowId){return $cartItem->id == $this->id;});       
        $this->isOnWish = $hasItem?->first()?->rowId;
        
    }

    public function addTowish($id){
        
        $wish = ShoppingCart::instance('wishlist');
        if (!$this->isOnWish) {
            $wish->add(['id'=>$id,'name'=>$this->product->name,'price'=>$this->product->product2sku->first()?->regular_price,'sales_price'=>$this->product->product2sku->first()?->sales_price,'qty'=>1]);
        }
        $this->isOnWish = $wish->search(function($cartItem,$rowId){return $cartItem->id == $this->id;})?->first()?->rowId;
        $this->dispatch('wish_check-'.$this->id);
        $this->dispatch('wishlist-counter');
    }

    public function removeWish($rid){
        ShoppingCart::instance('wishlist')->remove($rid);
        $this->dispatch('wish_check-'.$this->id);
        $this->dispatch('wishlist-counter');
    }

    #[Computed]
    public function size(){
        $sizeId = Product_attribute::where("product_id",$this->product->id)->where('name','size')->get('id');
        
        if (count($sizeId)) {
        return Product_attribute_sku::where("product_attribute_id",$sizeId[0]['id'])?->distinct()->pluck('value');
        
        }else{
        return [];
    }
    
    }
    
    #[Computed]
    public function color(){
        $colorId = Product_attribute::where("product_id",$this->product->id)->where('name','color')->get('id');
        
        if (count($colorId)) {
        return Product_attribute_sku::where("product_attribute_id",$colorId[0]['id'])?->distinct()->pluck('value');
        
        }else{
        return [];
        }
    
    }
    
    
    public function mount($item){
        $this->id = $item->id;
        $this->product = $item;
       

        $on_sale = on_sale::first();
        $this->is_on_sale_date = strtotime($on_sale?->sale_date)>strtotime(Carbon::now());
        $this->is_on_sale_status = $on_sale?->status;

        if ($this->product->product2sku && count($this->product->product2sku)==1) {
            $cart = ShoppingCart::instance('default');
            $this->isOnCart = $cart->search(function($cartItem,$rowId){return $cartItem->id == $this->product->product2sku->first()->id;})?->first()?->rowId;
        }

        $wish = ShoppingCart::instance('wishlist');
        $hasItem = $wish->search(function($cartItem,$rowId){return $cartItem->id == $this->id;});
        if ($hasItem->first()) {
            $this->isOnWish = $hasItem->first()->rowId;
        }
    }
};
?>

<div>
   
    <div class="product_card primary-color">
        <div class="card_img position-relative">
            <img class="img-full" src="{{asset('storage/'.$product->img)}}" alt="{{$product->name}}" />

            @if (count($product->product2sku)==1)
            <span class="cart_icon d-inline-block pointer position-absolute">
                @if ($this->isOnCart)
                <span
                    wire:click="removeCart('{{ShoppingCart::instance('default')->search(function($cartItem,$rowId){return $cartItem->id == $this->product->product2sku->first()->id;})->first()?->rowId}}')">
                    <svg width="100%" height="100%" viewBox="0 0 576 512">
                        <title>remove form cart</title>
                        <path style="
                                                                fill: var(--accent-color);
                                                                stroke: var(--accent-color);
                                                                stroke-linecap: round;
                                                                stroke-linejoin: round;
                                                                stroke-width: 32px;
                                                            "
                            d="M504.717 320H211.572l6.545 32h268.418c15.401 0 26.816 14.301 23.403 29.319l-5.517 24.276C523.112 414.668 536 433.828 536 456c0 31.202-25.519 56.444-56.824 55.994-29.823-.429-54.35-24.631-55.155-54.447-.44-16.287 6.085-31.049 16.803-41.548H231.176C241.553 426.165 248 440.326 248 456c0 31.813-26.528 57.431-58.67 55.938-28.54-1.325-51.751-24.385-53.251-52.917-1.158-22.034 10.436-41.455 28.051-51.586L93.883 64H24C10.745 64 0 53.255 0 40V24C0 10.745 10.745 0 24 0h102.529c11.401 0 21.228 8.021 23.513 19.19L159.208 64H551.99c15.401 0 26.816 14.301 23.403 29.319l-47.273 208C525.637 312.246 515.923 320 504.717 320zM408 168h-48v-40c0-8.837-7.163-16-16-16h-16c-8.837 0-16 7.163-16 16v40h-48c-8.837 0-16 7.163-16 16v16c0 8.837 7.163 16 16 16h48v40c0 8.837 7.163 16 16 16h16c8.837 0 16-7.163 16-16v-40h48c8.837 0 16-7.163 16-16v-16c0-8.837-7.163-16-16-16z" />
                    </svg>
                </span>
                @else
                <span wire:click.prevent="addToCart({{ $product->product2sku->first()->id }})">
                    <svg width="100%" height="100%" viewBox="0 0 576 512">
                        <title>add to cart</title>
                        <path style="
                                                                fill: none;
                                                                stroke: var(--accent-color);
                                                                stroke-linecap: round;
                                                                stroke-linejoin: round;
                                                                stroke-width: 32px;
                                                            "
                            d="M504.717 320H211.572l6.545 32h268.418c15.401 0 26.816 14.301 23.403 29.319l-5.517 24.276C523.112 414.668 536 433.828 536 456c0 31.202-25.519 56.444-56.824 55.994-29.823-.429-54.35-24.631-55.155-54.447-.44-16.287 6.085-31.049 16.803-41.548H231.176C241.553 426.165 248 440.326 248 456c0 31.813-26.528 57.431-58.67 55.938-28.54-1.325-51.751-24.385-53.251-52.917-1.158-22.034 10.436-41.455 28.051-51.586L93.883 64H24C10.745 64 0 53.255 0 40V24C0 10.745 10.745 0 24 0h102.529c11.401 0 21.228 8.021 23.513 19.19L159.208 64H551.99c15.401 0 26.816 14.301 23.403 29.319l-47.273 208C525.637 312.246 515.923 320 504.717 320zM408 168h-48v-40c0-8.837-7.163-16-16-16h-16c-8.837 0-16 7.163-16 16v40h-48c-8.837 0-16 7.163-16 16v16c0 8.837 7.163 16 16 16h48v40c0 8.837 7.163 16 16 16h16c8.837 0 16-7.163 16-16v-40h48c8.837 0 16-7.163 16-16v-16c0-8.837-7.163-16-16-16z" />
                    </svg>
                </span>
                @endif
            </span>
            @endif

            <span class="heart_iocn d-inline-block pointer position-absolute">
                @if ($isOnWish)
                <span
                    wire:click="removeWish('{{ShoppingCart::instance('wishlist')->search(function($cartItem,$rowId){return $cartItem->id == $this->id;})->first()?->rowId}}')">
                    <svg width="100%" height="100%" viewBox="0 0 512 512">
                        <title>remove form wishlist</title>
                        <path style="
                                                        fill: var(--accent-color);
                                                        stroke: var(--accent-color);
                                                        stroke-linecap: round;
                                                        stroke-linejoin: round;
                                                        stroke-width: 32px;
                                                    "
                            d="M256,448a32,32,0,0,1-18-5.57c-78.59-53.35-112.62-89.93-131.39-112.8-40-48.75-59.15-98.8-58.61-153C48.63,114.52,98.46,64,159.08,64c44.08,0,74.61,24.83,92.39,45.51a6,6,0,0,0,9.06,0C278.31,88.81,308.84,64,352.92,64,413.54,64,463.37,114.52,464,176.64c.54,54.21-18.63,104.26-58.61,153-18.77,22.87-52.8,59.45-131.39,112.8A32,32,0,0,1,256,448Z" />
                    </svg>
                </span>
            
                @else
                <span wire:click="addTowish({{$id}})">
                    <svg width="100%" height="100%" viewBox="0 0 512 512">
                        <title>Add to wishlist</title>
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
                @endif
            
            </span>

        </div>

        <div class="card_details">

            <div class="product_size center-flex gap-2 py-1">
                @foreach ($this->size() as $item)
                <span class="pointer kodchasan-bold fs-16 accent-bg py-1 px-2 rounded text-uppercase" wire:key='{{$loop->index}}'>
                    {{$item}} </span>
                @endforeach

            </div>

            @if ($product->brand)
                <a href="#"
                    class="product_brand_title text-uppercase kodchasan-medium fs-18 d-block un-link primary-color text-center py-1">{{$product->brand->brand}}
                </a>
            @endif

            <h3 class="product_title">
                <a href="{{route('product.details',$product->slug)}}"
                    class="d-block un-link primary-color text-center kodchasan-bold h3 fs-20">{{$product->name}}</a>
            </h3>

            
            @if ($product->product2sku)
            
                @if (count($product->product2sku)>1)
                
                <div class="product_prices center-flex flex-column gap-3">
                    @if ($product->product2sku->max('sales_price') > 0 && $this->is_on_sale_date && $this->is_on_sale_status)
                    <span @if ($product->product2sku->min('sales_price'))
                        class="text-decoration-line-through kodchasan-medium"
                        @else
                        class=" kodchasan-medium"
                        @endif
                        >
                        <span class="amount">{{$product->product2sku->min('regular_price')}} - {{$product->product2sku->max('regular_price')}}</span>
                    </span>
                    <span class="accent-color kodchasan-medium amount"> {{$product->product2sku->min('sales_price')}} -
                        {{$product->product2sku->max('sales_price')}}</span>
                    @else
                    <span class="accent-color kodchasan-medium amount"> {{$product->product2sku->min('regular_price')}} -
                        {{$product->product2sku->max('regular_price')}}</span>
                    @endif
                
                </div>
                
                @else
                
                <div class="product_prices center-flex gap-3">
                    @if ($product->product2sku->first()?->sales_price > 0 && $this->is_on_sale_date && $this->is_on_sale_status)
                    <span @if ($product->product2sku->min('sales_price'))
                        class="text-decoration-line-through kodchasan-medium"
                        @else
                        class=" kodchasan-medium"
                        @endif
                        >
                        <span class="amount">{{$product->product2sku->first()?->regular_price}}</span>
                    </span>
                    <span class="accent-color kodchasan-medium amount">{{$product->product2sku->first()?->sales_price}}</span>
                    @else
                    <span class="accent-color kodchasan-medium amount">{{$product->product2sku->first()?->regular_price}}</span>
                    @endif
                
                </div>
                
                @endif
            
            @endif

            <div class="action_buttons center-flex py-2 gap-2">
                <a class="un-link primary-color py-2 px-3 bg-info kodchasan-bold text-uppercase d-inline-block btn"
                    href="{{route('product.details',$product->slug)}}">shop
                    now</a>
            
                @if ($product->product2sku && count($product->product2sku)==1 && !$this->isOnCart)
                    <button class="btn btn-outline-success" wire:click="order_Btn">Buy Now</button>
                @endif
            </div>

            <div class="product_colors center-flex gap-2">
            
                @foreach ($this->color() as $item)
            
                <span class="Product_colors d-inline-block rounded-circle pointer" style="background-color: {{$item}};"
                    wire:key='{{$loop->index}}'></span>
                @endforeach
            
            </div>

        </div>
    </div>
    
</div>