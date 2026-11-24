<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\order;
use App\Models\Sku;

new 
#[Layout('layouts::admin')]
class extends Component
{
    public $order, $uid;

    #[Computed]
    public function order(){
        $this->order = order::where('uuid',$this->uid)->with('orderItems')->with('shipping')->with('transaction')->first();
    }

    public function updatePending($uid){
        $order = order::where('uuid',$uid)->first();
        $order->status = 'pending';
        $order->save();
        $this->order();
        $this->dispatch("swal.msg", title: 'Success', message: "Order Status has been updated successfully", icon: 'sucess');
        
    }
    public function updateProcessing($uid){
        $order = order::where('uuid',$uid)->first();
        $order->status = 'processing';
        $order->save();
        $this->order();
        $this->dispatch("swal.msg", title: 'Success', message: "Order Status has been updated successfully", icon: 'sucess');
        
    }
    public function updateShipped($uid){
        $order = order::where('uuid',$uid)->first();
        $order->status = 'shipped';
        $order->save();
        $this->order();
        $this->dispatch("swal.msg", title: 'Success', message: "Order Status has been updated successfully", icon: 'sucess');
        
    }
    
    public function updateCanceled($uid){
        $order = order::where('uuid',$uid)->first();
        $order->status = 'canceled';
        $order->cancel_date = DB::raw('CURRENT_DATE');
        $order->save();
        $this->order();
        $this->dispatch("swal.msg", title: 'Success', message: "Order Status has been updated successfully", icon: 'sucess');
        
    }

    public function updateDelivered($uid){
        $order = order::where('uuid',$uid)->first();
        $order->status = 'delivered';
        $order->delivered_date = DB::raw('CURRENT_DATE');
        $order->save();

        foreach ($order->orderItems as $item) {
            $sku = Sku::find($item->sku_id);
            $skuQty = $sku->quantity - $item->qty;
            $sku->quantity = $skuQty;
            $sku->save();
        }

        $this->order();
        $this->dispatch("swal.msg", title: 'Success', message: "Order Status has been updated successfully", icon: 'sucess');
        
    }

    

    public function mount($uid){
        $this->uid = $uid;
        $this->order = order::where('uuid',$uid)->with('orderItems')->with('shipping')->with('transaction')->first();
        // dd($this->order);
    }
};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Order Details' />
    <!-- -/page title -->

    <div>

        <div class="card">
            <div class=" card-header d-flex justify-content-between">
                <span>Order Details</span>
                <a href="{{route('orders')}}">All Order</a>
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
                                    <img class="img-full" src="{{asset('storage/'.$item->product?->img)}}" alt="{{$item->product->name}}">
                                </div>
                            </td>
                            <td>{{$item->sku->SKU}}</td>
                            <td>{{$item->price}}</td>
                            <td>{{$item->qty}}</td>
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

        @if ($order->user)            
            <div class="card mt-2">
                <div class="card-header">User Details</div>
            </div>

            <div class=" card-body">

                <table class=" table">
                    <tr>
                        <th>User Name:</th>
                        <td>{{$order->user->username}}</td>
                    </tr>
                    <tr>
                        <th>Name:</th>
                        <td>{{$order->user->name}}</td>
                    </tr>
                    <tr>
                        <th>Mail:</th>
                        <td>{{$order->user->email}}</td>
                    </tr>
                </table>

            </div>
        @endif

        <div class="card my-2">

            <div class=" card-header">
                <span>Transaction</span>
            </div>

            <div class=" card-body">
                
                @if ($order->transaction->mode == 'cod')
                    Cash on Dalivery
                @elseif($order->transaction->mode == 'cod_pd')
                    cash on Dalivery paid by dalivery charge
                @elseif($order->transaction->mode == 'ssl')
                    paid with ssl
                @endif
            </div>

            <div class=" card-footer">
                <div class=" d-flex gap-1 flex-wrap flex-column">
                    @if ($order->status !== 'delivered')                        
                        <button class="btn border border-1 border-info btn-secondary"
                            wire:loading.attr="disabled"
                            wire:click="updatePending('{{$order->uuid}}')">
                            <span wire:loading.remove>Pending</span>
                            <span wire:loading>...</span>
                        </button>
                        <button class="btn border border-1 border-info btn-primary"
                            wire:loading.attr="disabled"
                            wire:click="updateProcessing('{{$order->uuid}}')">
                            <span wire:loading.remove>Processing</span>
                            <span wire:loading>...</span>
                        </button>
                        <button class="btn border border-1 border-info btn-info"
                            wire:loading.attr="disabled"
                            wire:click="updateShipped('{{$order->uuid}}')">
                            <span wire:loading.remove>Shipped</span>
                            <span wire:loading>...</span>
                        </button>
                        <button class="btn border border-1 border-info btn-success"
                            wire:loading.attr="disabled"
                            wire:click="updateDelivered('{{$order->uuid}}')">
                            <span wire:loading.remove>Delivery</span>
                            <span wire:loading>...</span>
                        </button>
                        <button class="btn border border-1 border-info btn-danger"
                            wire:loading.attr="disabled"
                            wire:confirm='Are you sure you want to calcle this Order?' wire:click="updateCanceled('{{$order->uuid}}')">
                            <span wire:loading.remove>cancle</span>
                            <span wire:loading>...</span>
                        </button>
                    @endif
                </div>
            </div>

        </div>
    </div>

</section>

<style>
    .product-img{
        width: 80px;
        height: 80px;
    }
</style>