<?php

use Livewire\Component;
use Soap\ShoppingCart\Facades\ShoppingCart;
use App\Models\Product;
use App\Models\on_sale;
use App\Models\Sku;
use Carbon\Carbon;
use App\Models\coupon;

new class extends Component
{
    public $cartContent, $is_on_sale_date, $is_on_sale_status;
    public $useCoupon = false;
    public $couponCode = '';
    public $discount = '';

    public function cartRemove($rId){
        ShoppingCart::instance('default')->remove($rId);
        $this->dispatch('cart-counter');
    }

    public function quantityPlus($rId,$sku){
        $getSku = Sku::where('SKU',$sku)->first();        
        
        if ($getSku->quantity > 0) {
            $item = ShoppingCart::instance('default')->get($rId);
            $itemQty = $item->qty;
            $itemQty++;
            if ($itemQty > $getSku->quantity) {
                $this->dispatch("swal.alete", title: '!', message: "the product quantity is limit cross", icon: 'error');
            } else {
                ShoppingCart::instance('default')->update($rId,$itemQty);
            }            
        } else {
            $this->dispatch("swal.alete", title: '!', message: "the product is not abailable", icon: 'error');
        }  
        
        if (session()->has('coupon_')) {
            $this->remove_coupon();
        }
        
    }

    public function quantityMinus($rId,$sku){
        $getSku = Sku::where('SKU',$sku)->first();

        $item = ShoppingCart::instance('default')->get($rId);
        $itemQty = $item->qty;
        $itemQty--;

        if ($itemQty < 1) {
            $this->dispatch("swal.alete", title: '!', message: "the product quantity is not select liss then one", icon: 'error');
        } else {
            ShoppingCart::instance('default')->update($rId,$itemQty);
        }

        if (session()->has('coupon_')) {
            $this->remove_coupon();
        }
        
    }

    public function discount_session($code,$type,$value,$cart_value,$discount_amount){
        session()->put('coupon_', [
            'code'=>$code,
            'type'=>$type,
            'value'=>$value,
            'cart_value'=>$cart_value,
            'discount_amount'=>$discount_amount,
        ]);
        $this->discount = $discount_amount;
    }

    public function coupon_applay(){
        if ($this->useCoupon && $this->couponCode) {

            if ($coupon = coupon::where('coupon_code',$this->couponCode)->first()) {
                if (strtotime(Carbon::now()->format('Y-m-d')) <= strtotime($coupon->expiry_date)) {
                    if ($coupon->cart_value <= ShoppingCart::instance('default')->total()) {
                        if ($coupon->coupon_type == 'flat') {
                            $this->discount_session($coupon->coupon_code,$coupon->coupon_type,$coupon->coupon_value,$coupon->cart_value,$coupon->coupon_value);
                        } else {
                            $getDiscount = (ShoppingCart::instance('default')->total()*($coupon->coupon_value/100));
                            $this->discount_session($coupon->coupon_code,$coupon->coupon_type,$coupon->coupon_value,$coupon->cart_value,$getDiscount);
                        }
                        $this->dispatch("swal.alete", title: 'Success', message: "coupon added", icon: 'success');
                    } else {
                        $this->dispatch("swal.alete", title: 'Opps', message: "Update your Cart", icon: 'error');
                    }
                    
                } else {
                    $this->dispatch("swal.alete", title: 'Opps', message: "Coupon is expire", icon: 'error');
                }                
            } else {
                $this->dispatch("swal.alete", title: 'Opps', message: "Invalid Coupon", icon: 'error');
            }
            
        }
    }

    public function remove_coupon(){
        session()->forget('coupon_');
        $this->discount = '';
        $this->couponCode = '';
        $this->useCoupon = false;
        $this->dispatch("swal.alete", title: 'Opps', message: "Removed coupon", icon: 'error');
    }

    public function mount(){
        $on_sale = on_sale::first();
        $this->is_on_sale_date = strtotime($on_sale->sale_date)>strtotime(Carbon::now());
        $this->is_on_sale_status = $on_sale->status;

        foreach (ShoppingCart::instance('default')->content() as $item) {
            $getSku = Sku::where('SKU',$item->options->sku)->first();
            ShoppingCart::instance('default')->update($item->rowId,['price'=>($getSku->sales_price > 0 && $this->is_on_sale_date && $this->is_on_sale_status) ? $getSku->sales_price:$getSku->regular_price]);
        }

        if (session()->has('coupon_')) {
            $this->discount = session()->get('coupon_')['discount_amount'];
            $this->couponCode = session()->get('coupon_')['code'];
        }
    }
};
?>

<main class="secondary-bg pb-5 pb-lg-0">
    
    <!-- page Head -->
    <section class="container-fluid text-center py-5 primary-color">
        <div class="kodchasan-regular h2">Your Cart</div>
        <div class="kodchasan-medium fs-18">Home / cart</div>
    </section>
    <!-- -/ page Head -->

    <!-- cart -->
    <section>
        <div class=" container secondary-bg">
            <!-- product list -->
            <div class="">
    
                @forelse (ShoppingCart::instance('default')->content() as $item)
                    <div
                        class=" d-flex flex-column gap-2 flex-md-row align-items-md-center justify-content-md-between my-2 border-bottom border-1 border-primary">
                    
                        <div  class=" text-center">
                            <button wire:click="cartRemove('{{$item->rowId}}')"
                                class="btn fs-18 fw-bolder border border-1 border-danger px-3 py-1 rounded-circle">-</button>
                        </div>
                    
                        <div class=" center-flex">
                            <div class="single_img_cart">
                                <img class=" img-full" src="{{route('img',$item->options->img)}}" alt="{{$item->options->img}}">
                            </div>
                        </div>
                    
                        <div class=" primary-color fs-16 kodchasan-regular d-flex justify-content-between">
                    
                            <a href="{{route('product.details',$item->options->slug.'/'.$item->options->sku)}}" class=" un-link">{{$item->name}}</a>
                        </div>
                    
                        <div class=" flex-md-column gap-2 primary-color fs-16 kodchasan-regular d-flex justify-content-between">
                            <b class=" ">Price</b>
                            <span>Tk {{$item->price}}</span>
                        </div>
                    
                        <div
                            class=" flex-md-column gap-2 primary-color fs-16 kodchasan-regular d-flex justify-content-between primary-color">
                            <b class=" ">Quantity</b>
                            <div class=" d-md-flex justify-content-center align-items-center">
                                <button wire:click="quantityMinus('{{$item->rowId}}','{{$item->options->sku}}')" class="btn fs-18 fw-bolder border border-1 border-info px-3 py-1 text-center">-</button>
                                <span class=" kodchasan-bold fs-18 mx-2">{{$item->qty}}</span>
                                <button wire:click="quantityPlus('{{$item->rowId}}','{{$item->options->sku}}')" class="btn fs-18 fw-bolder border border-1 border-info px-3 py-1 text-center">+</button>
                            </div>
                        </div>
                    
                        <div class=" flex-md-column gap-2 primary-color fs-16 kodchasan-regular d-flex justify-content-between">
                            <b class=" ">Subtotal</b>
                            <span>Tk {{$item->subtotal()}}</span>
                        </div>
                    
                    </div>
                @empty
                    <h3>Add to cart product</h3>
                @endforelse
    
                
    
                
    
            </div>
            <!-- /product list -->
    
            <div class="row">
                <div class="col-md-6"></div>
                <div class="col-md-6">
                    <div class=" secondary-bg primary-color mt-2">
                        <div>
                            <span class=" h1 kodchasan-bold">Cart Total</span>
                        </div>
    
                        <div
                            class=" d-flex justify-content-between kodchasan-medium fs-18 border-bottom border-1 border-info">
                            <span>Sub total</span>
                            <span>TK {{ShoppingCart::instance('default')->subtotal()}}</span>
                        </div>

                        @if ($this->discount)
                            <div
                                class=" d-flex justify-content-between align-items-center kodchasan-medium fs-18 border-bottom border-1 border-info">
                                <div class=" d-flex flex-column gap-2">
                                    <span class=" d-inline-block">
                                        <label>Discount</label>
                                    </span>
                                    <div>
                                        <span>coupon code: {{$this->couponCode}}</span>
                                        <button wire:click='remove_coupon' class="btn">Remove coupon</button>
                                    </div>
                                </div>
                                <span>TK {{number_format($this->discount,2)}}</span>
                            </div>
                            
                            <div class=" d-flex justify-content-between kodchasan-medium fs-18 border-bottom border-1 border-info">
                                <span>Total after discount</span>
                                <span>TK {{number_format((ShoppingCart::instance('default')->total() - $this->discount),2)}}</span>
                            </div>
                        @else
                            
                            <div
                                class=" d-flex justify-content-between align-items-center kodchasan-medium fs-18 border-bottom border-1 border-info">
                                <div class=" d-flex flex-column gap-2">
                                    <span class=" d-inline-block">
                                        <input wire:model.live="useCoupon" type="checkbox" >
                                        <label>Use cupon code</label>
                                    </span>
                                    <div wire:show="useCoupon">
                                        <input wire:model.live.blur="couponCode" type="text" placeholder="coupon code">
                                        <button class="btn" wire:click='coupon_applay'>Applay</button>
                                    </div>
                                </div>
                                
                            </div>
        
                            <div
                                class=" d-flex justify-content-between kodchasan-medium fs-18 border-bottom border-1 border-info">
                                <span>Total</span>
                                <span>TK {{ShoppingCart::instance('default')->total()}}</span>
                            </div>
                        @endif

    
                        <div
                            class=" d-flex justify-content-between align-items-center kodchasan-medium fs-18 border-bottom border-1 border-info gap-3 pb-1">
                            <span>Shipping</span>
    
                            <div class=" d-flex flex-column gap-1">
                                <p>Chose address</p>
    
                                <div>
                                    <label>Region/Division</label>
                                    <br>
                                    <select name="" id="">
                                        <option value="">Dhaka</option>
                                        <option value="">Shylate</option>
                                    </select>
                                </div>
    
                                <div>
                                    <label>City</label>
                                    <br>
                                    <select name="" id="">
                                        <option value="">Gazipur</option>
                                        <option value="">Narayangonj</option>
                                    </select>
                                </div>
    
                                <div>
                                    <label for="">Zip Code</label>
                                    <br>
                                    <input type="text">
                                </div>
    
                                <div>
                                    <label for="">Contact No</label>
                                    <br>
                                    <input type="text">
                                </div>
    
                            </div>
    
                        </div>
    
                        <div class=" d-flex justify-content-between kodchasan-medium fs-18 ">
                            <button
                                class="btn kodchasan-bold fs-18 border border-1 border-success primary-bg secondary-color mt-2">Proceed
                                To Checkout</button>
                        </div>
    
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /cart -->

</main>