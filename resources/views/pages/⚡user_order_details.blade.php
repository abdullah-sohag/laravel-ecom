<?php

use Livewire\Component;
use App\Models\order;
use App\Models\Sku;

new class extends Component
{
    public $order, $uid;

    #[Computed]
    public function order(){
        $this->order = order::where('uuid',$this->uid)->with('orderItems')->with('shipping')->with('transaction')->first();
    }

    public function mount($id){
        $this->uid = $id;
        $this->order = order::where('uuid',$id)->with('orderItems')->with('shipping')->with('transaction')->first();
        // dd($id);
    }
};
?>

<main class="secondary-bg pb-5 pb-lg-0 default">

    <!-- page Head -->
    <section class="container-fluid text-center py-5 primary-color">
        <div class="kodchasan-regular h2">Order Details</div>
        <div class="kodchasan-medium fs-18">Home / Orders / Details</div>
    </section>
    <!-- -/ page Head -->

    <section class=" container">

        <div class="card">
            <div class=" card-header d-flex justify-content-between">
                <span>Order Details</span>
                <a href="{{route('user.order')}}">All Order</a>
            </div>
        
            <div class=" card-body">
                <div>
                    <table class=" table">
                        <tr>
                            <th>
                                <span>Order id - </span>
                                <span>{{$order->uuid}}</span>
                            </th>
                            <th>
                                <span>Order Date</span>
                                <span>{{$order->created_at}}</span>
                            </th>
                            <th>
                                <span>Status</span>
                                <span>{{$order->status}}</span>
                            </th>
                            <th>
                                @if ($order->status == 'delivered')
                                <span>Delivery Date</span>
                                <span>{{$order?->delivered_date}}</span>
                                @elseif($order->status == 'canceled')
                                <span>Calcle Date</span>
                                <span>{{$order?->cancel_date}}</span>
                                @endif
        
                            </th>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class=" card mt-2">
        
            <div class=" card-header">
                <span>Order Items</span>
            </div>
        
            <div class=" card-body">
                <table class=" table">
                    <thead>
                        <tr>
                            <td>#</td>
                            <td>Product Name</td>
                            <td>Product Image</td>
                            <td>Product Sku</td>
                            <td>Price</td>
                            <td>Qty</td>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->orderItems as $item)
                        <tr wire:key="{{$item->id}}">
                            <td>{{$loop->index+1}}</td>
                            <td>{{$item->product->name}}</td>
                            <td>
                                <div class="product-img">
                                    <img class="img-full" src="{{asset('storage/'.$item->product?->img)}}"
                                        alt="{{$item->product->name}}">
                                </div>
                            </td>
                            <td>{{$item->sku->SKU}}</td>
                            <td>{{$item->price}}</td>
                            <td>{{$item->qty}}</td>
                            <td>
                                @if ($order->status == 'delivered')
                                    <a href="{{route('product.review',[$item->product_id,$item->id])}}">Review</a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
        
            </div>
            <div class=" card-footer">
                <div>
                    <b>Order Summery</b>
                    <div>
                        <strong>Subtotal : </strong> <span>{{$order->subtotal}}</span><br>
                        <strong>Discount : </strong> <span>{{$order->discount}}</span><br>
                        <strong>Tax : </strong> <span>{{$order->tax}}</span><br>
                        <strong>Shipping cost : </strong> <span>{{$order->shipping_cost}}</span><br>
                        <strong>Totla : </strong> <span>{{$order->total}}</span><br>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-2">
        
            <div class=" card-header">
                <span>Shipping Address</span>
            </div>
        
            <div class=" card-body">
                @if ($order->is_shipping_different)
                <table class=" table">
                    <tr>
                        <th>Name:</th>
                        <td>{{$order->shipping->name}}</td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td>{{$order->shipping->phone}}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{$order->shipping->email}}</td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td>{{$order->shipping->address}}</td>
                    </tr>
                    <tr>
                        <th>City:</th>
                        <td>{{$order->shipping->city}}</td>
                    </tr>
                    <tr>
                        <th>Zip:</th>
                        <td>{{$order->shipping->zip}}</td>
                    </tr>
                    <tr>
                        <th>State:</th>
                        <td>{{$order->shipping->state}}</td>
                    </tr>
                    <tr>
                        <th>Country:</th>
                        <td>{{$order->shipping->country}}</td>
                    </tr>
                </table>
                @else
                <table class=" table">
                    <tr>
                        <th>Name:</th>
                        <td>{{$order->name}}</td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td>{{$order->phone}}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{$order->email}}</td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td>{{$order->address}}</td>
                    </tr>
                    <tr>
                        <th>City:</th>
                        <td>{{$order->city}}</td>
                    </tr>
                    <tr>
                        <th>Zip:</th>
                        <td>{{$order->zip}}</td>
                    </tr>
                    <tr>
                        <th>State:</th>
                        <td>{{$order->state}}</td>
                    </tr>
                    <tr>
                        <th>Country:</th>
                        <td>{{$order->country}}</td>
                    </tr>
                </table>
                @endif
            </div>
        </div>

        <div class="card mt-2">
        
            <div class="card-header">
                <span>Billing Address</span>
            </div>
        
            <div class=" card-body">
        
                <table class=" table">
                    <tr>
                        <th>Name:</th>
                        <td>{{$order->name}}</td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td>{{$order->phone}}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{$order->email}}</td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td>{{$order->address}}</td>
                    </tr>
                    <tr>
                        <th>City:</th>
                        <td>{{$order->city}}</td>
                    </tr>
                    <tr>
                        <th>Zip:</th>
                        <td>{{$order->zip}}</td>
                    </tr>
                    <tr>
                        <th>State:</th>
                        <td>{{$order->state}}</td>
                    </tr>
                    <tr>
                        <th>Country:</th>
                        <td>{{$order->country}}</td>
                    </tr>
                    <tr>
                        <th>IP:</th>
                        <td>{{$order->user_ip}}</td>
                    </tr>
                </table>
        
            </div>
        </div>

        <div class="card my-2">
        
            <div class=" card-header">
                <span>Transaction</span>
            </div>
        
            <div class=" card-body">
                @if ($order->transaction->mode == 'cod')
                Cash on Dalivery
                @endif
            </div>
        
            <div class=" card-footer">
                <a href="{{route('order-invoice',$uid)}}" target="_blank" >PDF</a>
            </div>
            
        
        </div>

        
    </section>

</main>

<style>
    .product-img {
        width: 80px;
        height: 80px;
    }
</style>