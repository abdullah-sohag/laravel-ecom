<?php

use Livewire\Component;
use Soap\ShoppingCart\Facades\ShoppingCart;
use App\Models\f_shipping_methods;
use App\Models\w_shipping_methods;

new class extends Component
{
    public $isBillingAddress = false;
    public $shippingCharge;

    public function mount(){
        if (session()->has('shippingAddress_')) {
            $sate_id = session()->get('shippingAddress_')['state'];
            $shippingMethod = f_shipping_methods::where('state_id',$sate_id)->first();
            
            if ($shippingMethod->is_weight_class) { 
                $shippingWeightClass = w_shipping_methods::where('state_id',$sate_id)->orderBY('charge','ASC')->get();               
                if ($shippingWeightClass->count()>0) {
                    $cartWeight = ShoppingCart::instance('default')->weight();
                    $i = 0;
                    $coutinueLoop = true;
                    do {
                        
                        if ($cartWeight <= $shippingWeightClass[$i]->weight) {
                            $this->shippingCharge = $shippingWeightClass[$i]->charge;
                            $coutinueLoop = false;
                        }
                        $i++;
                    } while ($i <= $shippingWeightClass->count() && $coutinueLoop);
                }
            }elseif ($shippingMethod->cart_amount > 0 && ShoppingCart::instance('default')->subtotal() >= $shippingMethod->cart_amount) {
                $this->shippingCharge = 0;
            }elseif ($shippingMethod->charge > 0 && !$shippingMethod->qty) {
                $this->shippingCharge = $shippingMethod->charge;
            }elseif ($shippingMethod->charge > 0 && $shippingMethod->qty) {
                $this->shippingCharge = ($shippingMethod->charge * ShoppingCart::instance('default')->count());
            }

            
        }

        
    }
};
?>

<main class="secondary-bg pb-5 pb-lg-0">

    <!-- page Head -->
    <section class="container-fluid text-center py-5 primary-color">
        <div class="kodchasan-regular h2">Your Cart</div>
        <div class="kodchasan-medium fs-18">Home / Checkout</div>
    </section>
    <!-- -/ page Head -->

    <!-- check out details -->
    <section class=" secondary-bg">
        <div class="container">
            <div class="row">
                <div class=" col-md-6">
                    <div>
                        <div class=" primary-color kodchasan-bold d-flex justify-content-between fs-18">
                            <b>Product</b>
                            <b>Total</b>
                        </div>
    
                        @foreach (ShoppingCart::instance('default')->content() as $item)                           
                            <div class=" d-flex gap-2 justify-content-between shadow mb-1">
                                <div class=" d-flex gap-1">
                                    <div class="checkout_product_img">
                                        <img class=" img-full" src="{{route('img',$item->options->img)}}" alt="">
                                    </div>
                                    <div>
                                        <a class=" un-link kodchasan-bold fs-14 primary-color" href="{{route('product.details',$item->options->slug.'/'.$item->options->sku)}}">{{$item->name}}</a>
        
                                        <div class=" kodchasan-bold fs-16">
                                            <span>Tk {{$item->price}}</span> * <span>{{$item->qty}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class=" kodchasan-bold fs-18">TK {{$item->subtotal()}}</div>
                            </div>
                        @endforeach
    
    
                        <div
                            class=" primary-color kodchasan-bold d-flex justify-content-between fs-18 border-bottom border-1 border-info">
                            <b>Sub total</b>
                            <b>TK {{ShoppingCart::instance('default')->subtotal()}}</b>
                        </div>
    
                        
    
                        <div
                            class=" my-1 primary-color kodchasan-bold d-flex justify-content-between fs-18 align-items-center border-bottom border-1 border-info">
                            <span>Shipping</span>
                            <span>{{$this->shippingCharge}}</span>
                        </div>
    
                        <div
                            class=" my-1 primary-color kodchasan-bold d-flex justify-content-between fs-18 align-items-center border-bottom border-1 border-info">
                            <span>Total</span>
                            <span>TK {{ShoppingCart::instance('default')->total()}}</span>
                        </div>
    
                    </div>
                </div>
    
                <div class=" col-md-6">
                    <div class=" d-flex flex-column gap-2">
                        <div class=" my-1"><input wire:model.live='isBillingAddress' type="checkbox" class=" pointer"> <span class=" h4 kodchasan-bold">Use Difrent Billing Information</span></div>
                        @if ($this->isBillingAddress)                            
                            <div  class=" d-flex flex-column gap-3" >
                                <div class="my-1 kodchasan-bold fs-18">
                                    <label for="">Full Name</label><br>
                                    <input type="text" >
                                </div>
                                <div class="my-1 kodchasan-bold fs-18">
                                    <label for="">Email</label><br>
                                    <input type="email" >
                                </div>
                                <div class="my-1 kodchasan-bold fs-18">
                                    <label for="">Phone</label><br>
                                    <input type="text" >
                                </div>
                                <div class="my-1 kodchasan-bold fs-18">
                                    <label for="">Full Address</label><br>
                                    <textarea cols="30" rows="3"></textarea>
                                </div>

                                <div class="my-1 kodchasan-bold fs-18">
                                    <label for="">Zip Code</label><br>
                                    <input type="text">
                                </div>
                            </div>
                        @endif
    
                        <div class="my-1">
                            <div class="h4 kodchasan-bold">Shipping And Billing Address</div>
    
                            <div class="">
                                <address class=" kodchasan-bold fs-16">
                                    Region/Divition: Dhaka,
                                    <br>
                                    City: Gazipur,
                                    <br>
                                    Zip: 1235,
                                    <br>
                                    Contact No: 01235488
                                </address>
                                <button class="btn kodchasan-bold fs-16 border border-2 border-info">Change address</button>
                            </div>
    
                            <div class="d-hide">
                                <div class=" d-flex flex-column gap-2">
                                    <div class=" kodchasan-bold primary-color fs-16">
                                        <label for="">Region/Divition</label>
                                        <select name="" id="">
                                            <option value="">Dhaka</option>
                                            <option value="">Shylate</option>
                                        </select>
                                    </div>
                                    <div class=" kodchasan-bold primary-color fs-16">
                                        <label for="">City</label>
                                        <select name="" id="">
                                            <option value="">Gazipur</option>
                                            <option value="">Narasingdi</option>
                                        </select>
                                    </div>
                                    <div class=" kodchasan-bold primary-color fs-16">
                                        <label for="">Zip code</label>
                                        <input type="text">
                                    </div>
                                    <div class=" kodchasan-bold primary-color fs-16">
                                        <label for="">Contact No</label>
                                        <input type="text">
                                    </div>
                                    <div>
                                        <button class="btn kodchasan-bold fs-16 primary-bg secondary-color">submit</button>
                                    </div>
                                </div>
                            </div>
    
    
                            <div class=" py-3">
                                <div><span class=" h3 kodchasan-bold primary-color">Payment</span></div>
    
                                <div>
                                    <div class=" kodchasan-bold fs-16">
                                        <input type="checkbox" name="" id="">
                                        <label for="">Cash on Delivery</label>
                                    </div>
                                    <div>
                                        Pay with cash upon delivery.
                                    </div>
                                </div>
                            </div>
    
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- -/ check out details -->

</main>