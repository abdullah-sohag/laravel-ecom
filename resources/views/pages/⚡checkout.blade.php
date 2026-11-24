<?php

use Livewire\Component;
use Soap\ShoppingCart\Facades\ShoppingCart;
use App\Models\f_shipping_methods;
use App\Models\w_shipping_methods;
use App\Models\service_country;
use App\Models\service_country_state;
use App\Models\order;
use App\Models\order_item;
use App\Models\shipping_address;
use App\Models\transaction;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Request;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\confirm_order;

use Illuminate\Support\Facades\Http;



new class extends Component
{
    public $isBillingAddress = false;
    public $discount;
    public $shipping_country, $shipping_state, $shipping_town, $shipping_zip_code, $shipping_address, $shipping_name, $shipping_contactNo, $shipping_email, $state_cod, $payShipping;
    public $billing_name, $billing_mail, $billing_phone, $billing_address, $billing_zip, $billing_country, $billing_state, $billing_city;
    public $shippingMethod,$cartAmontFree,$shippingWeightClass,$unitChargeShipping,$shippingCharge;
    public $mode;
    public $userIp;

    public $ssl_name, $ssl_email, $ssl_phone, $ssl_amount;

    public function mailInvoice($order=[],$item,$mod,$too,$difrentShip=[],$sub='Order Invoice form Nandhonik'){
        
        $data=[
                'order'=>$order,
                'item'=>$item,
                'mode'=>$mod,
                'difrentShip'=>$difrentShip,
                ];
                
                
                try {      
                    Mail::to($too)->send(new confirm_order($data,$sub));
                                  
                } catch (Throwable $e) {
                    Log::error('Mail send problem: ' . $e->getMessage());
                }
    }

    public function shippingAddressChange(){
        return redirect()->route('shopping.cart');
    }

    public function getUserIPOrer() {
        // Check if the user is behind a shared internet connection
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }
        // Check if the user is behind a proxy
        elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            // X-Forwarded-For can return a comma-separated list of IPs. The first one is the client.
            $ip_list = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            $ip = trim($ip_list[0]);
        }
        // Default fallback
        else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        
        // Validate the IP address format (IPv4 or IPv6)
        // return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';

        $this->userIp = filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
    }

    
    public function checkOut(){
        

        if ($this->mode) {
        
            if (!$this->state_cod && $this->mode == 'cod') {
                Log::alert('payment method select');
                $this->dispatch("swal.alete", title: 'Warning', message: "something is worng", icon: 'error');
            }elseif ($this->payShipping) {
                Log::alert('payment method select');
                $this->dispatch("swal.alete", title: 'Warning', message: "something is worng", icon: 'error');
            }
            else{

                $valid_check_biling = Validator::make(
                    [
                        'billing_name'=>$this->billing_name,
                        'billing_mail'=>$this->billing_mail,
                        'billing_phone'=>$this->billing_phone,
                        'billing_address'=>$this->billing_address,
                        'billing_zip'=>$this->billing_zip,
                        'billing_country'=>$this->billing_country,
                        'billing_state'=>$this->billing_state,
                        'billing_city'=>$this->billing_city,
                    ],
                    [
                        'billing_name'=>'required',
                        'billing_mail'=>'required',
                        'billing_phone'=>'required',
                        'billing_address'=>'required',
                        'billing_zip'=>'required',
                        'billing_country'=>'required',
                        'billing_state'=>'required',
                        'billing_city'=>'required',
                    ]
                );
    
                $order = new order();
                if (auth()->user()) {
                    $order->user_id = auth()->user()->id;
                }
                // $order->user_ip = Request::ip();
                $order->user_ip = $this->userIp;
                $order->browser_uid = session()->get('browserId_');
                $order->subtotal = ShoppingCart::instance('default')->subtotal();
                $order->discount = $this->discount;
                $order->tax = ShoppingCart::instance('default')->tax();
                $order->shipping_cost = number_format($this->shippingCharge,2);
                $order->total = ((int)ShoppingCart::instance('default')->total() + $this->shippingCharge -
                $this->discount);
    
                if ($this->isBillingAddress) {
    
                    $valid_check_biling->validate();
    
                    $order->name = $this->billing_name;
                    $order->phone = $this->billing_phone;
                    $order->email = $this->billing_mail;
                    $order->address = $this->billing_address;
                    $order->city = $this->billing_city;
                    $order->zip = $this->billing_zip;
                    $order->state = $this->billing_state;
                    $order->country = $this->billing_country;
                    $order->is_shipping_different = true;

                    $to=[$this->billing_mail];
                    $nameM = $this->billing_name;
                } else {
                    $order->name = $this->shipping_name;
                    $order->phone = $this->shipping_contactNo;
                    $order->email = $this->shipping_email;
                    $order->address = $this->shipping_address;
                    $order->city = $this->shipping_town;
                    $order->zip = $this->shipping_zip_code;
                    $order->state = $this->shipping_state;
                    $order->country = $this->shipping_country;
                    $order->is_shipping_different = false;

                    $to=[$this->shipping_email];
                    $nameM = $this->shipping_name;
                }        
                $order->status = 'pending';

                $order->save();//order save
    
                foreach (ShoppingCart::instance('default')->content() as $item) {
                    $orderItem = new order_item();
                    $orderItem->product_id = $item->options->product_id;
                    $orderItem->sku_id = $item->id;
                    $orderItem->order_id = $order->id;
                    $orderItem->price = $item->price;
                    $orderItem->qty = $item->qty;
                    $orderItem->save();
                }
                
                    $shipping_address = [];
                
                if ($this->isBillingAddress) {
                    $shipping_address = new shipping_address();
    
                    $shipping_address->order_id = $order->id;
                    $shipping_address->name = $this->shipping_name;
                    $shipping_address->phone = $this->shipping_contactNo;
                    $shipping_address->email = $this->shipping_email;
                    $shipping_address->address = $this->shipping_address;
                    $shipping_address->city = $this->shipping_town;
                    $shipping_address->zip = $this->shipping_zip_code;
                    $shipping_address->state = $this->shipping_state;
                    $shipping_address->country = $this->shipping_country;
                    $shipping_address->save();
                }
                
                $transaction = new transaction();
    
                if (auth()->user()) {
                    $transaction->user_id = auth()->user()->id;
                }
                $transaction->order_id = $order->id;
                if ($this->mode == 'cod') {
                    $transaction->mode = 'cod';
                    $transaction->status = 'pending';
                }
                
                $transaction->save();

                
                $this->mailInvoice($order,ShoppingCart::instance('default')->content(),$transaction->mode,$to,$shipping_address);
                
                
                ShoppingCart::instance('default')->destroy();
                session()->forget('shippingAddress_');
                session()->forget('coupon_');
                
                return redirect()->route('thenkyou');
            }

      }else {
        $this->dispatch("swal.alete", title: 'Warning', message: "please select payment method", icon: 'error');
      }
    }


    public function ssl_checkout(){

        $storeId = env('SSLC_STORE_ID');
        $storePassword = env('SSLC_STORE_PASSWORD');
        $sandbox = env('SSLC_SANDBOX', true);

        $url = $sandbox
        ? 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php'
        : 'https://secure.sslcommerz.com/gwprocess/v4/api.php';

        // $tranId = uniqid();
        

        $valid_check_biling = Validator::make(
                    [
                        'billing_name'=>$this->billing_name,
                        'billing_mail'=>$this->billing_mail,
                        'billing_phone'=>$this->billing_phone,
                        'billing_address'=>$this->billing_address,
                        'billing_zip'=>$this->billing_zip,
                        'billing_country'=>$this->billing_country,
                        'billing_state'=>$this->billing_state,
                        'billing_city'=>$this->billing_city,
                    ],
                    [
                        'billing_name'=>'required',
                        'billing_mail'=>'required',
                        'billing_phone'=>'required',
                        'billing_address'=>'required',
                        'billing_zip'=>'required',
                        'billing_country'=>'required',
                        'billing_state'=>'required',
                        'billing_city'=>'required',
                    ]
                );

        $order = new order();

        if (auth()->user()) {
            $order->user_id = auth()->user()->id;
        }

        // $order->user_ip = Request::ip();
        $order->user_ip = $this->userIp;
        $order->browser_uid = session()->get('browserId_');
        $order->subtotal = ShoppingCart::instance('default')->subtotal();
        $order->discount = $this->discount;
        $order->tax = ShoppingCart::instance('default')->tax();
        $order->shipping_cost = number_format($this->shippingCharge,2);
        $order->total = ((int)ShoppingCart::instance('default')->total() + $this->shippingCharge -
        $this->discount);

        if ($this->isBillingAddress) {
            $valid_check_biling->validate();
            
            $order->name = $this->billing_name;
            $order->phone = $this->billing_phone;
            $order->email = $this->billing_mail;
            $order->address = $this->billing_address;
            $order->city = $this->billing_city;
            $order->zip = $this->billing_zip;
            $order->state = $this->billing_state;
            $order->country = $this->billing_country;
            $order->is_shipping_different = true;
            
            $to=[$this->billing_mail];
            $nameM = $this->billing_name;
            
        }else {
            $order->name = $this->shipping_name;
            $order->phone = $this->shipping_contactNo;
            $order->email = $this->shipping_email;
            $order->address = $this->shipping_address;
            $order->city = $this->shipping_town;
            $order->zip = $this->shipping_zip_code;
            $order->state = $this->shipping_state;
            $order->country = $this->shipping_country;
            $order->is_shipping_different = false;

            $to=[$this->shipping_email];
            $nameM = $this->shipping_name;

        }
        $order->status = 'pending';
        $order->save();
        
        foreach (ShoppingCart::instance('default')->content() as $item) {
                    $orderItem = new order_item();
                    $orderItem->product_id = $item->options->product_id;
                    $orderItem->sku_id = $item->id;
                    $orderItem->order_id = $order->id;
                    $orderItem->price = $item->price;
                    $orderItem->qty = $item->qty;
                    $orderItem->save();
        }
    
        if ($this->isBillingAddress) {
                    $shipping_address = new shipping_address();
    
                    $shipping_address->order_id = $order->id;
                    $shipping_address->name = $this->shipping_name;
                    $shipping_address->phone = $this->shipping_contactNo;
                    $shipping_address->email = $this->shipping_email;
                    $shipping_address->address = $this->shipping_address;
                    $shipping_address->city = $this->shipping_town;
                    $shipping_address->zip = $this->shipping_zip_code;
                    $shipping_address->state = $this->shipping_state;
                    $shipping_address->country = $this->shipping_country;
                    $shipping_address->save();
        }

                $transaction = new transaction();
    
                if (auth()->user()) {
                    $transaction->user_id = auth()->user()->id;
                }
                $transaction->order_id = $order->id;
                // $transaction->id_transaction = $tranId;
                
                $transaction->mode = 'ssl';                
                
                $transaction->save();
        
        
        $postData = [
            'store_id' => $storeId,
            'store_passwd' => $storePassword,
            'total_amount' => $order->total,
            'currency' => 'BDT',
            'tran_id' => $order->id,
            'success_url' => url('/payment/success'),
            'fail_url' => url('/payment/fail'),
            'cancel_url' => url('/payment/cancel'),
            'ipn_url' => url('/payment/ipn'),
            'cus_name' => $order->name,
            'cus_email' => $order->email,
            'cus_phone' => $order->phone,
            'cus_add1' => $order->address,
            'cus_city' => $order->city,
            'cus_country' => $order->country,
        ];

        $response = Http::asForm()->post($url, $postData);
        $responseData = $response->json();
        
        if ($responseData['status'] == 'SUCCESS') {
            // dd($responseData);
            // $this->mailInvoice($nameM,$order->subtotal,$order->discount,$order->tax,$order->total,ShoppingCart::instance('default')->content(),$to);
            return redirect($responseData['GatewayPageURL']);
        } else {
            return back()->with('error', $responseData['failed_reason'] ?? 'Payment failed');
        }

    }


    public function checkOutPd(){
        if ($this->payShipping) {

            $storeId = env('SSLC_STORE_ID');
            $storePassword = env('SSLC_STORE_PASSWORD');
            $sandbox = env('SSLC_SANDBOX', true);
            
            $url = $sandbox
            ? 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php'
            : 'https://secure.sslcommerz.com/gwprocess/v4/api.php';


            $valid_check_biling = Validator::make(
                    [
                        'billing_name'=>$this->billing_name,
                        'billing_mail'=>$this->billing_mail,
                        'billing_phone'=>$this->billing_phone,
                        'billing_address'=>$this->billing_address,
                        'billing_zip'=>$this->billing_zip,
                        'billing_country'=>$this->billing_country,
                        'billing_state'=>$this->billing_state,
                        'billing_city'=>$this->billing_city,
                    ],
                    [
                        'billing_name'=>'required',
                        'billing_mail'=>'required',
                        'billing_phone'=>'required',
                        'billing_address'=>'required',
                        'billing_zip'=>'required',
                        'billing_country'=>'required',
                        'billing_state'=>'required',
                        'billing_city'=>'required',
                    ]
                );

            $order = new order();

            if (auth()->user()) {
                $order->user_id = auth()->user()->id;
            }

            $order->user_ip = $this->userIp;
            $order->browser_uid = session()->get('browserId_');
            $order->subtotal = ShoppingCart::instance('default')->subtotal();
            $order->discount = $this->discount;
            $order->tax = ShoppingCart::instance('default')->tax();
            $order->shipping_cost = number_format($this->shippingCharge,2);
            $order->total = ((int)ShoppingCart::instance('default')->total() + $this->shippingCharge -
            $this->discount);

            if ($this->isBillingAddress) {
                $valid_check_biling->validate();
                
                $order->name = $this->billing_name;
                $order->phone = $this->billing_phone;
                $order->email = $this->billing_mail;
                $order->address = $this->billing_address;
                $order->city = $this->billing_city;
                $order->zip = $this->billing_zip;
                $order->state = $this->billing_state;
                $order->country = $this->billing_country;
                $order->is_shipping_different = true;            
                
            }else {
                $order->name = $this->shipping_name;
                $order->phone = $this->shipping_contactNo;
                $order->email = $this->shipping_email;
                $order->address = $this->shipping_address;
                $order->city = $this->shipping_town;
                $order->zip = $this->shipping_zip_code;
                $order->state = $this->shipping_state;
                $order->country = $this->shipping_country;
                $order->is_shipping_different = false;
            }
            $order->status = 'pending';
            $order->save();

            foreach (ShoppingCart::instance('default')->content() as $item) {
                $orderItem = new order_item();
                $orderItem->product_id = $item->options->product_id;
                $orderItem->sku_id = $item->id;
                $orderItem->order_id = $order->id;
                $orderItem->price = $item->price;
                $orderItem->qty = $item->qty;
                $orderItem->save();
            }

            if ($this->isBillingAddress) {
                $shipping_address = new shipping_address();
                
                $shipping_address->order_id = $order->id;
                $shipping_address->name = $this->shipping_name;
                $shipping_address->phone = $this->shipping_contactNo;
                $shipping_address->email = $this->shipping_email;
                $shipping_address->address = $this->shipping_address;
                $shipping_address->city = $this->shipping_town;
                $shipping_address->zip = $this->shipping_zip_code;
                $shipping_address->state = $this->shipping_state;
                $shipping_address->country = $this->shipping_country;
                $shipping_address->save();
            }

            $transaction = new transaction();
            
            if (auth()->user()) {
                $transaction->user_id = auth()->user()->id;
            }
            $transaction->order_id = $order->id;
            // $transaction->id_transaction = $tranId;
            
            $transaction->mode = 'cod_pd';
            
            $transaction->save();

            $postData = [
            'store_id' => $storeId,
            'store_passwd' => $storePassword,
            'total_amount' => $order->shipping_cost,
            'currency' => 'BDT',
            'tran_id' => $order->id,
            'success_url' => url('/payment/success'),
            'fail_url' => url('/payment/fail'),
            'cancel_url' => url('/payment/cancel'),
            'ipn_url' => url('/payment/ipn'),
            'cus_name' => $order->name,
            'cus_email' => $order->email,
            'cus_phone' => $order->phone,
            'cus_add1' => $order->address,
            'cus_city' => $order->city,
            'cus_country' => $order->country,
            ];
            
            $response = Http::asForm()->post($url, $postData);
            $responseData = $response->json();
            
            if ($responseData['status'] == 'SUCCESS') {
                return redirect($responseData['GatewayPageURL']);
            } else {
                return back()->with('error', $responseData['failed_reason'] ?? 'Payment failed');
            }

        } else {
            Log::alert('payment method select');
            $this->dispatch("swal.alete", title: 'Warning', message: "something is worng", icon: 'error');
        }
        
    }
    
    

    public function mount(){

        $this->getUserIPOrer();

        if (!session()->has('shippingAddress_') || ShoppingCart::instance('default')->count()<1) {
            return redirect()->route('shopping.cart');
        }

        if (session()->has('coupon_')) {
            $this->discount = session()->get('coupon_')['discount_amount'];
        } else {
            $this->discount = 0;
        }
        

        if (session()->has('shippingAddress_')) {
            $sate_id = session()->get('shippingAddress_')['state'];
            $this->state_cod = service_country_state::find($sate_id)->cod;
            $this->payShipping = service_country_state::find($sate_id)->payShipping;
            $shippingMethod = f_shipping_methods::where('state_id',$sate_id)->first();
            
            if ($shippingMethod?->is_weight_class) { 
                $this->shippingWeightClass = w_shipping_methods::where('state_id',$sate_id)->orderBY('charge','ASC')->get();               
                if ($this->shippingWeightClass->count()>0) { 
                    //weight class shipping
                    $this->shippingMethod = 'Weight';
                    $cartWeight = ShoppingCart::instance('default')->weight();
                    $i = 0;
                    $coutinueLoop = true;
                    $loopNumber = ($this->shippingWeightClass->count()-1);
                    do {
                        
                        if ($cartWeight <= $this->shippingWeightClass[$i]->weight) {
                            $this->shippingCharge = number_format($this->shippingWeightClass[$i]->charge,2);
                            $coutinueLoop = false;
                        }else {
                            $this->shippingCharge = number_format($this->shippingWeightClass[$loopNumber]->charge,2);
                        }
                        
                        $i++;
                    } while ($i <= $loopNumber && $coutinueLoop);
                }
            }elseif ($shippingMethod?->cart_amount > 0 && ShoppingCart::instance('default')->subtotal() >= $shippingMethod->cart_amount) {
                //free shipping condition on order amount
                $this->shippingMethod = 'conditionalFree';
                $this->cartAmontFree = $shippingMethod->cart_amount;
                $this->shippingCharge = number_format(0,2);
            }elseif ($shippingMethod?->charge > 0 && !$shippingMethod->qty) {
                //flat rate shipping
                $this->shippingMethod = 'flatRate';
                $this->unitChargeShipping = $shippingMethod->charge;
                $this->shippingCharge = number_format($shippingMethod->charge,2);
            }elseif ($shippingMethod?->charge > 0 && $shippingMethod->qty) {
                //per quantity flat rate
                $this->shippingMethod = 'perItem';
                $this->unitChargeShipping = $shippingMethod->charge;
                $this->shippingCharge = number_format($shippingMethod->charge * ShoppingCart::instance('default')->count(),2);
            }else {
                //free shipping
                $this->shippingMethod = 'Free';
                $this->shippingCharge = number_format(0,2);
            }

            $this->shipping_country = service_country::find(session()->get('shippingAddress_')['country'])->country_name;
            $this->shipping_state = service_country_state::find(session()->get('shippingAddress_')['state'])->state;
            $this->shipping_town = session()->get('shippingAddress_')['town'];
            $this->shipping_zip_code = session()->get('shippingAddress_')['zip_code'];
            $this->shipping_address = session()->get('shippingAddress_')['address'];
            $this->shipping_name = session()->get('shippingAddress_')['name'];
            $this->shipping_contactNo = session()->get('shippingAddress_')['contactNo'];
            $this->shipping_email = session()->get('shippingAddress_')['email'];
        }

        
    }
};
?>

<main class="secondary-bg pb-5 pb-lg-0">
    <!-- page Head -->
    <section class="container-fluid text-center py-5 primary-color">
        <div class="kodchasan-regular h2">Check Out</div>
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
                            <div class=" d-flex gap-2 justify-content-between shadow mb-1 p-1 rounded">
                                <div class=" d-flex gap-1">
                                    <div class="checkout_product_img">
                                        <img class=" img-full" src="{{asset('storage/'.$item->options->img)}}" alt="">
                                    </div>
                                    <div>
                                        <a class=" un-link kodchasan-bold fs-14 primary-color" href="{{route('product.details',$item->options->slug.'/'.$item->options->sku)}}">{{$item->name}}</a>
        
                                        <div class=" kodchasan-bold fs-16">
                                            <span class="amount primary-color kodchasan-regular">{{$item->price}}</span> * <span>{{$item->qty}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class=" kodchasan-bold fs-18"><span class="amount primary-color kodchasan-regular">{{$item->subtotal()}}</span></div>
                            </div>
                        @endforeach
    
    
                        <div
                            class=" primary-color kodchasan-bold d-flex justify-content-between fs-18 border-bottom border-1 border-info">
                            <b>Sub total</b>
                            <b> <span class="amount">{{ShoppingCart::instance('default')->subtotal()}}</span></b>
                        </div>

                        <div class=" primary-color kodchasan-bold d-flex justify-content-between fs-18 border-bottom border-1 border-info">
                            <span>Discount</span>
                            <span class="amount">{{$this->discount}}</span>
                        </div>
                        
                        <div
                            class=" my-1 primary-color kodchasan-bold d-flex justify-content-between fs-18 align-items-center border-bottom border-1 border-info">
                            <span>Total Weight</span>
                            <span>{{ShoppingCart::instance('default')->weight()}} KG</span>
                        </div>                        
    
                        <div
                            class=" my-1 primary-color kodchasan-bold d-flex justify-content-between fs-18 align-items-center border-bottom border-1 border-info">
                            <span>Shipping</span>
                            <span class="amount">{{number_format($this->shippingCharge,2)}}</span>
                        </div>

                        @if (session()->has('coupon_'))
                            <div
                                class=" my-1 primary-color kodchasan-bold d-flex justify-content-between fs-18 align-items-center border-bottom border-1 border-info">
                                <span>Total</span>
                                <span class="amount">{{number_format(((int)ShoppingCart::instance('default')->total() + (int)$this->shippingCharge - (int)$this->discount),2)}}</span>
                            </div>
                        @else                            
                            <div
                                class=" my-1 primary-color kodchasan-bold d-flex justify-content-between fs-18 align-items-center border-bottom border-1 border-info">
                                <span>Total</span>
                                <span class="amount">{{number_format(((int)ShoppingCart::instance('default')->total() + (int)$this->shippingCharge),2)}}</span>
                            </div>
                        @endif
    
    
                    </div>

                    <div class=" pt-2 primary-color kodchasan-regular">
                        <p>Shipping</p>
                        @if ($shippingMethod == 'Free')
                            <p>Free shipping</p>
                        @elseif($shippingMethod == 'perItem')
                            <p>Shipping Per item * <span class="amount">{{$this->unitChargeShipping}}</span></p>
                        @elseif($shippingMethod == 'flatRate')
                            <p>Shipping Flat rate * <span class="amount">{{$this->unitChargeShipping}}</span></p>
                        @elseif($shippingMethod == 'conditionalFree')
                            <p>Order amount <span class="amount">{{$cartAmontFree}}</span> or more The shipping charge is free</p>
                        @elseif($shippingMethod == 'Weight')
                            <ul>
                            @foreach ($shippingWeightClass as $item)
                                <li>Weight {{$item->weight}}KG shipping cost <span class=" amount">{{$item->charge}}</span></li>
                            @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
    
                <div class=" col-md-6 primary-color kodchasan-regular">
                    <div class=" d-flex flex-column gap-2">
                        <div class=" my-1"><input wire:model.live='isBillingAddress' type="checkbox" class=" pointer"> <span class=" h4 kodchasan-bold">Use Difrent Billing Information</span></div>
                        
                        @if ($this->isBillingAddress)                            
                            <div  class=" d-flex flex-column gap-3" >
                                <div class="my-1 kodchasan-bold fs-18">
                                    <label for="">Full Name</label><br>
                                    <input wire:model.live.blur='billing_name' type="text" >
                                    @error('billing_name')
                                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                    @enderror
                                </div>
                                <div class="my-1 kodchasan-bold fs-18">
                                    <label for="">Email</label><br>
                                    <input wire:model.live.blur='billing_mail' type="email" >
                                    @error('billing_mail')
                                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                    @enderror
                                </div>
                                <div class="my-1 kodchasan-bold fs-18">
                                    <label for="">Phone</label><br>
                                    <input wire:model.live.blur='billing_phone' type="text" >
                                    @error('billing_phone')
                                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                    @enderror
                                </div>
                                <div class="my-1 kodchasan-bold fs-18">
                                    <label for="">Full Address</label><br>
                                    <textarea wire:model.live.blur='billing_address' cols="30" rows="3"></textarea>
                                    @error('billing_address')
                                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                    @enderror
                                </div>

                                <div class="my-1 kodchasan-bold fs-18">
                                    <label for="">Zip Code</label><br>
                                    <input wire:model.live.blur='billing_zip' type="text">
                                    @error('billing_zip')
                                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                    @enderror
                                </div>

                                <div class="my-1 kodchasan-bold fs-18">
                                    <label for="">City</label><br>
                                    <input wire:model.live.blur='billing_city' type="text">
                                    @error('billing_city')
                                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                    @enderror
                                </div>
                                <div class="my-1 kodchasan-bold fs-18">
                                    <label for="">state</label><br>
                                    <input wire:model.live.blur='billing_state' type="text">
                                    @error('billing_state')
                                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                    @enderror
                                </div>

                                <div class="my-1 kodchasan-bold fs-18">
                                    <label for="">country</label><br>
                                    <input wire:model.live.blur='billing_country' type="text">
                                    @error('billing_country')
                                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                    @enderror
                                </div>

                            </div>
                        @endif
    
                        <div class="my-1">
                            <div class="h4 kodchasan-bold">Shipping <span wire:show='!isBillingAddress'>And Billing</span> Address</div>
    
                            <div class="">
                                <address class=" kodchasan-bold fs-16">
                                    Country: {{$this->shipping_country}},
                                    <br>
                                    Region/Divition: {{$this->shipping_state}},
                                    <br>
                                    City / Town: {{$this->shipping_town}},
                                    <br>
                                    Zip: {{$this->shipping_zip_code}},
                                    <br>
                                    Address: {{$this->shipping_address}}.
                                    <br>
                                    Name: {{$this->shipping_name}}.
                                    <br>
                                    Contact No: {{$this->shipping_contactNo}}.
                                    <br>
                                    Email: {{$this->shipping_email}}.
                                </address>
                                <button wire:click='shippingAddressChange' class="btn kodchasan-bold fs-16 border border-2 border-info secondary-color primary-bg">Change shipping address</button>
                            </div>
    
                            
    
    
                            <div class=" py-3">
                                <div><span class=" h3 kodchasan-bold primary-color">Payment</span></div>
                                
                                <div>
                                    
                                    @if ($state_cod)  
                                        
                                        <div wire:show='!isBillingAddress'>
                                            @if ($this->shippingCharge > 0 && $this->payShipping)
                                                <div class=" kodchasan-bold fs-16">
                                                    <input wire:model.live='mode' type="radio" name="payment_method" value="cod_pd">
                                                    <label>Cash on Delivery By confirm delivery cost</label>
                                                </div>
                                            @else
                                                <div class=" kodchasan-bold fs-16">
                                                    <input wire:model.live='mode' type="radio" name="payment_method" value="cod">
                                                    <label>Cash on Delivery </label>
                                                </div>
                                            @endif
                                        </div>
                                    
                                        
                                    @endif

                                    <div class=" kodchasan-bold fs-16">
                                        <input wire:model.live='mode' type="radio" name="payment_method" value="ssl">
                                        <label>Pay With ssl</label>
                                    </div>
                                    <div class=" kodchasan-bold fs-16">
                                        <input wire:model.live='mode' type="radio" name="payment_method" value="paypal">
                                        <label>Pay With Paypal</label>
                                    </div>
                                    
                                                                       
                                        <div class="info-content" wire:show="mode == 'ssl'">

                                            <button wire:click='ssl_checkout' class="btn btn-primary" wire:loading.attr="disabled">
                                                <span wire:loading.remove>Check Out</span>
                                                <span wire:loading>...</span>
                                            </button>

                                        </div>

                                        <div wire:show='!isBillingAddress'>
                                            @if ($this->shippingCharge > 0 && $this->payShipping)
                                                <div class=" pt-2" wire:show="mode == 'cod_pd'">
                                                    <button wire:click='checkOutPd' class="btn btn-primary" wire:loading.attr="disabled">
                                                        <span wire:loading.remove>Pay & Check Out</span>
                                                        <span wire:loading>...</span>
                                                    </button>
                                                </div>
                                            @else
                                                <div class=" pt-2" wire:show="mode == 'cod'">
                                                    <button wire:click='checkOut' class="btn btn-primary" wire:loading.attr="disabled">
                                                        <span wire:loading.remove>Check Out</span>
                                                        <span wire:loading>...</span>
                                                    </button>
                                                </div>
                                            @endif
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