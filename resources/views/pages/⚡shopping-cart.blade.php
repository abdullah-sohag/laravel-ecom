<?php

use Livewire\Component;
use Soap\ShoppingCart\Facades\ShoppingCart;
use App\Models\Product;
use App\Models\on_sale;
use App\Models\Sku;
use App\Models\service_country_state;
use App\Models\service_country;
use Carbon\Carbon;
use App\Models\coupon;
use Illuminate\Support\Facades\Validator;

new class extends Component
{
    public $cartContent, $is_on_sale_date, $is_on_sale_status;
    public $useCoupon = false;
    public $couponCode = '';
    public $discount = '';

    public $country, $state, $town, $zip_code, $address, $name, $contactNo, $email;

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
                $this->dispatch("swal.msg", title: '!', message: "the product quantity is limit cross", icon: 'error');
            } else {
                ShoppingCart::instance('default')->update($rId,$itemQty);
            }            
        } else {
            $this->dispatch("swal.msg", title: '!', message: "the product is not abailable", icon: 'error');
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
            $this->dispatch("swal.msg", title: '!', message: "the product quantity is not select liss then one", icon: 'error');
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

            if ($coupon = coupon::where('is_active',true)->where('coupon_code',$this->couponCode)->first()) {
                if (strtotime(Carbon::now()->format('Y-m-d')) <= strtotime($coupon->expiry_date)) {
                    if ($coupon->cart_value <= (int)ShoppingCart::instance('default')->total()) {
                        
                        if ($coupon->coupon_type == 'flat') {
                            $this->discount_session($coupon->coupon_code,$coupon->coupon_type,$coupon->coupon_value,$coupon->cart_value,$coupon->coupon_value);
                        } else {
                            $getDiscount = (ShoppingCart::instance('default')->total()*($coupon->coupon_value/100));
                            $this->discount_session($coupon->coupon_code,$coupon->coupon_type,$coupon->coupon_value,$coupon->cart_value,$getDiscount);
                        }
                        $this->dispatch("swal.msg", title: 'Success', message: "coupon added", icon: 'success');
                    } else {
                        $this->dispatch("swal.msg", title: 'Opps', message: "Update your Cart", icon: 'error');
                    }
                    
                } else {
                    $this->dispatch("swal.msg", title: 'Opps', message: "Coupon is expire", icon: 'error');
                }                
            } else {
                $this->dispatch("swal.msg", title: 'Opps', message: "Invalid Coupon", icon: 'error');
            }
            
        }
    }

    public function remove_coupon(){
        session()->forget('coupon_');
        $this->discount = '';
        $this->couponCode = '';
        $this->useCoupon = false;
        $this->dispatch("swal.msg", title: 'Opps', message: "Removed coupon", icon: 'error');
    }

    public function CountryList(){
        return service_country::where('status','1')->get();
    }
    public function StateList(){
        return service_country_state::where('status','1')->where('service_country_id',$this->country)->get();
    }

    public function procide_to_checkout($browserId = null){
        session()->put('browserId_',$browserId);
        $valid_check = Validator::make(
            [
                'country' => $this->country,
                'state' => $this->state,
                'town' => $this->town,
                'zip_code' => $this->zip_code,
                'address' => $this->address,
                'name' => $this->name,
                'contactNo' => $this->contactNo,
                'email' => $this->email,
            ],
            [
                'country' => 'required',
                'state' => 'required',
                'town' => 'required',
                'zip_code' => 'required',
                'address' => 'required',
                'name' => 'required',
                'contactNo' => 'required|numeric',
                'email' => 'required|email',
            ]
        );

        $valid_check->validate();

        session()->put('shippingAddress_',[
            'country' => $this->country,
            'state' => $this->state,
            'town' => $this->town,
            'zip_code' => $this->zip_code,
            'address' => $this->address,
            'name' => $this->name,
            'contactNo' => $this->contactNo,
            'email' => $this->email,
        ]);

        return redirect()->route('checkout');
    }

    public function mount(){
        
        $on_sale = on_sale::first();
        $this->is_on_sale_date = strtotime($on_sale?->sale_date)>strtotime(Carbon::now());
        $this->is_on_sale_status = $on_sale?->status;

        foreach (ShoppingCart::instance('default')->content() as $item) {
            $getSku = Sku::where('SKU',$item->options->sku)->first();
            ShoppingCart::instance('default')->update($item->rowId,['price'=>($getSku->sales_price > 0 && $this->is_on_sale_date && $this->is_on_sale_status) ? $getSku->sales_price:$getSku->regular_price]);
        }

        if (session()->has('coupon_')) {
            $this->discount = session()->get('coupon_')['discount_amount'];
            $this->couponCode = session()->get('coupon_')['code'];
        }

        if (session()->has('shippingAddress_') && ShoppingCart::instance('default')->content()->count()) {
            $this->country = session()->get('shippingAddress_')['country'];
            $this->state = session()->get('shippingAddress_')['state'];
            $this->town = session()->get('shippingAddress_')['town'];
            $this->zip_code = session()->get('shippingAddress_')['zip_code'];
            $this->address = session()->get('shippingAddress_')['address'];
            $this->name = session()->get('shippingAddress_')['name'];
            $this->contactNo = session()->get('shippingAddress_')['contactNo'];
            $this->email = session()->get('shippingAddress_')['email'];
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
                                class="btn fs-18 fw-bolder border border-1 border-danger px-3 py-1 rounded-circle primary-color">-</button>
                        </div>
                    
                        <div class=" center-flex">
                            <div class="single_img_cart">
                                <img class=" img-full" src="{{asset('storage/'.$item->options->img)}}" alt="{{$item->name}}">
                            </div>
                        </div>
                    
                        <div class=" primary-color fs-16 kodchasan-regular d-flex justify-content-between">
                    
                            <a class=" kodchasan-regular" href="{{route('product.details',$item->options->slug.'/'.$item->options->sku)}}" class=" un-link">{{$item->name}}</a>
                        </div>
                    
                        <div class=" flex-md-column gap-2 primary-color fs-16 kodchasan-regular d-flex justify-content-between">
                            <b class=" kodchasan-bold">Price</b>
                            <span class="amount kodchasan-regular">{{$item->price}}</span>
                        </div>
                    
                        <div
                            class=" flex-md-column gap-2 primary-color fs-16 kodchasan-regular d-flex justify-content-between primary-color">
                            <b class="kodchasan-bold">Quantity</b>
                            <div class=" d-md-flex justify-content-center align-items-center">
                                <button wire:click="quantityMinus('{{$item->rowId}}','{{$item->options->sku}}')" class="btn fs-18 fw-bolder border border-1 border-info px-3 py-1 text-center primary-color">-</button>
                                <span class=" kodchasan-bold fs-18 mx-2">{{$item->qty}}</span>
                                <button wire:click="quantityPlus('{{$item->rowId}}','{{$item->options->sku}}')" class="btn fs-18 fw-bolder border border-1 border-info px-3 py-1 text-center primary-color">+</button>
                            </div>
                        </div>
                    
                        <div class=" flex-md-column gap-2 primary-color fs-16 kodchasan-regular d-flex justify-content-between">
                            <b class="kodchasan-bold">Subtotal</b>
                            <span class="amount kodchasan-regular">{{$item->subtotal()}}</span>
                        </div>
                    
                    </div>
                @empty
                    <h3 class=" kodchasan-medium primary-color">NO Item In The Cart</h3>
                @endforelse
    
                
    
                
    
            </div>
            <!-- /product list -->
    
            <div class="row">
                <div class="col-md-6"></div>
                @if (ShoppingCart::instance('default')->content()->count())                    
                    <div class="col-md-6">
                        <div class=" secondary-bg primary-color mt-2">
                            <div>
                                <span class=" h1 kodchasan-bold">Cart Total</span>
                            </div>
        
                            <div
                                class=" d-flex justify-content-between kodchasan-medium fs-18 border-bottom border-1 border-info">
                                <span>Sub total</span>
                                <span class="amount">{{ShoppingCart::instance('default')->subtotal()}}</span>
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
                                            <button wire:loading.attr="disabled" wire:click='remove_coupon' class="btn kodchasan-regular primary-color">Remove coupon</button>
                                        </div>
                                    </div>
                                    <span class="amount">{{number_format($this->discount,2)}}</span>
                                </div>
                                
                                <div class=" d-flex justify-content-between kodchasan-medium fs-18 border-bottom border-1 border-info">
                                    <span>Total after discount</span>
                                    <span class="amount">{{number_format((ShoppingCart::instance('default')->total() - $this->discount),2)}}</span>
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
                                            <button wire:loading.attr="disabled" class="btn primary-color kodchasan-regular" wire:click='coupon_applay'>Applay</button>
                                        </div>
                                    </div>
                                    
                                </div>
            
                                <div
                                    class=" d-flex justify-content-between kodchasan-medium fs-18 border-bottom border-1 border-info">
                                    <span>Total Weight</span>
                                    <span>{{ShoppingCart::instance('default')->weight()}} KG</span>
                                </div>
                                <div
                                    class=" d-flex justify-content-between kodchasan-medium fs-18 border-bottom border-1 border-info">
                                    <span>Total</span>
                                    <span class="amount">{{ShoppingCart::instance('default')->total()}}</span>
                                </div>
                            @endif

        
                            <div
                                class="d-flex flex-column align-items-center kodchasan-medium fs-18 border-bottom border-1 border-info gap-3 pb-1">
                                <div class=" mt-3"><b>Shipping / Dalivery Address</b></div>
        
                                <div class=" d-flex flex-column gap-1">
                                    <p>Chose address</p>
        
                                    <div class=" py-2">
                                        <label class=" kodchasan-medium fs-16 secondary-bg primary-color">Country</label>
                                        <br>
                                        <select wire:model.live='country' class="kodchasan-light fs-14 p-1">
                                            <option value="">Select One</option>
                                            @foreach ($this->CountryList() as $item)
                                            <option wire:key='{{$item->id}}' value="{{$item->id}}">{{$item->country_name}}</option>
                                            @endforeach
                                        </select>

                                        @error('country')
                                        <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                        @enderror
                                    </div>
        
                                    <div class=" py-2">
                                        <label class=" kodchasan-medium fs-16 secondary-bg primary-color">State</label>
                                        <br>
                                        <select wire:model.live='state' class="kodchasan-light fs-14 p-1">
                                            <option value="">Select One</option>
                                            @foreach ($this->StateList() as $item)
                                                <option wire:key="$item->id" value="{{$item->id}}">{{$item->state}}</option>
                                            @endforeach
                                        </select>

                                        @error('state')
                                        <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                        @enderror
                                    </div>
        
                                    <div class=" py-2">
                                        <label class=" kodchasan-medium fs-16 secondary-bg primary-color" for="">City / Town</label>
                                        <br>
                                        <input wire:model.live.blur='town' class="kodchasan-light fs-14 p-1" type="text">

                                        @error('town')
                                        <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                        @enderror
                                    </div>

                                    <div class=" py-2">
                                        <label class=" kodchasan-medium fs-16 secondary-bg primary-color" for="">Zip Code</label>
                                        <br>
                                        <input wire:model.live.blur='zip_code' class="kodchasan-light fs-14 p-1" type="text">

                                        @error('zip_code')
                                        <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                        @enderror
                                    </div>

                                    <div class=" py-2">
                                        <label class=" kodchasan-medium fs-16 secondary-bg primary-color" for="">Address</label>
                                        <br>
                                        <textarea wire:model.live.blur='address' class=" kodchasan-light fs-14 p-1" cols="30" rows="4"></textarea>

                                        @error('address')
                                        <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                        @enderror
                                    </div>

                                    <div class=" py-2">
                                        <label class=" kodchasan-medium fs-16 secondary-bg primary-color" for="">Name</label>
                                        <br>
                                        <input wire:model.live.blur='name' class="kodchasan-light fs-14 p-1" type="text">

                                        @error('name')
                                        <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                        @enderror
                                    </div>
        
                                    <div class=" py-2">
                                        <label class=" kodchasan-medium fs-16 secondary-bg primary-color" for="">Contact No</label>
                                        <br>
                                        <input wire:model.live.blur='contactNo' class="kodchasan-light fs-14 p-1" type="text">

                                        @error('contactNo')
                                        <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                        @enderror
                                    </div>

                                    <div class=" py-2">
                                        <label class=" kodchasan-medium fs-16 secondary-bg primary-color" for="">Email</label>
                                        <br>
                                        <input wire:model.live.blur='email' class="kodchasan-light fs-14 p-1" type="email">

                                        @error('email')
                                        <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                        @enderror
                                    </div>
        
                                </div>
        
                            </div>
        
                            <div class=" d-flex justify-content-between kodchasan-medium fs-18 ">
                                <button wire:loading.attr="disabled" wire:click="procide_to_checkout(`${userUId}`)"
                                    class="btn kodchasan-bold fs-18 border border-1 border-success primary-bg secondary-color mt-2">
                                    <span wire:loading.remove>
                                        Proceed
                                        To Checkout
                                    </span>
                                    <span wire:loading>...</span>
                                </button>
                            </div>
        
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </section>
    <!-- /cart -->

</main>