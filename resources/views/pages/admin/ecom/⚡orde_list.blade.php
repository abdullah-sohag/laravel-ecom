<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\DB;
use App\Models\order;
use Livewire\Attributes\Url;

new 
#[Layout('layouts::admin')]
class extends Component
{

    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    #[Computed]
    public function orderList(){
        return order::orderBy('created_at','DESC')->with('shipping')->paginate(6);
    }

    public function updatePending($uid){
        $order = order::where('uuid',$uid)->first();
        $order->status = 'pending';
        $order->save();
        $this->dispatch("swal.alete", title: 'Success', message: "Order Status is Updated successfuly", icon: 'sucess');
    }
    public function updateProcessing($uid){
        $order = order::where('uuid',$uid)->first();
        $order->status = 'processing';
        $order->save();
        $this->dispatch("swal.alete", title: 'Success', message: "Order Status is Updated successfuly", icon: 'sucess');
    }
    public function updateShipped($uid){
        $order = order::where('uuid',$uid)->first();
        $order->status = 'shipped';
        $order->save();
        $this->dispatch("swal.alete", title: 'Success', message: "Order Status is Updated successfuly", icon: 'sucess');
    }

    public function updateCanceled($uid){
        $order = order::where('uuid',$uid)->first();        
        $order->status = 'canceled';         
        $order->cancel_date = DB::raw('CURRENT_DATE');        
        $order->save();
        $this->dispatch("swal.alete", title: 'Success', message: "Order Status is Updated successfuly", icon: 'sucess');        
    }
    public function updateDelivered($uid){
        $order = order::where('uuid',$uid)->first();        
        $order->status = 'delivered';        
        $order->delivered_date = DB::raw('CURRENT_DATE');        
        $order->save();
        $this->dispatch("swal.alete", title: 'Success', message: "Order Status is Updated successfuly", icon: 'sucess');        
    }

    #[Url(history: true)]
    public $search = '';
    #[Computed]
    public function result_result(){
    if (strlen($this->search) > 2) {
        return order::where('uuid',$this->search)->get();
    
    }else {
        return [];
    }
    }
};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Order lists' />
    <!-- -/page title -->

    <div>
        <div>
            <input type="search" wire:model.live="search" placeholder="search by order id" >
        </div>
        <table class="table table-striped primary-color">
            <thead>
                <tr>
                    <th scope="col">Index</th>
                    <th scope="col">Order Details</th>
                    <th scope="col">Shipping Address</th>
                    <th scope="col">Billing Address</th>
                    <th scope="col">Status</th>
                    <th scope="col">Order Date</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>

            @if (strlen($this->search) > 2)
                <tbody>
                    @foreach ($this->result_result() as $item)
                    <tr wire:key='{{$item->uuid}}'>
                        <td>{{$loop->index + 1}}</td>
                        <td>
                            <div>
                                <b>Sub total</b> <span> {{$item->subtotal}}</span><br>
                                <b>Discount</b> <span> - {{$item->discount}}</span><br>
                                <b>Tax</b> <span> {{$item->tax}}</span><br>
                                <b>Shipping Cost</b> <span> {{$item->shipping_cost}}</span><br>
                                <b>Total</b> <span> {{$item->total}}</span><br>
                            </div>
                        </td>
                        <td>
                            @if ($item->shipping)
                            <div>
                                <b>Name:</b> <span>{{$item?->shipping?->name}}</span><br>
                                <b>Phone:</b> <span>{{$item?->shipping?->phone}}</span><br>
                                <b>Email:</b> <span>{{$item?->shipping?->email}}</span><br>
                                <b>Address:</b> <span>{{$item?->shipping?->address}}</span><br>
                                <b>City:</b> <span>{{$item?->shipping?->city}}</span><br>
                                <b>Zip:</b> <span>{{$item?->shipping?->zip}}</span><br>
                                <b>State:</b> <span>{{$item?->shipping?->state}}</span><br>
                                <b>Country:</b> <span>{{$item?->shipping?->country}}</span><br>
                            </div>
                            @else
                            <div>
                                <b>Name:</b> <span>{{$item?->name}}</span><br>
                                <b>Phone:</b> <span>{{$item?->phone}}</span><br>
                                <b>Email:</b> <span>{{$item?->email}}</span><br>
                                <b>Address:</b> <span>{{$item?->address}}</span><br>
                                <b>City:</b> <span>{{$item?->city}}</span><br>
                                <b>Zip:</b> <span>{{$item?->zip}}</span><br>
                                <b>State:</b> <span>{{$item?->state}}</span><br>
                                <b>Country:</b> <span>{{$item?->country}}</span><br>
                            </div>
                            @endif
                        </td>
                        <td>
                            <div>
                                <b>Name:</b> <span>{{$item?->name}}</span><br>
                                <b>Phone:</b> <span>{{$item?->phone}}</span><br>
                                <b>Email:</b> <span>{{$item?->email}}</span><br>
                                <b>Address:</b> <span>{{$item?->address}}</span><br>
                                <b>City:</b> <span>{{$item?->city}}</span><br>
                                <b>Zip:</b> <span>{{$item?->zip}}</span><br>
                                <b>State:</b> <span>{{$item?->state}}</span><br>
                                <b>Country:</b> <span>{{$item?->country}}</span><br>
                                <b>IP:</b> <span>{{$item?->user_ip}}</span><br>
                            </div>
                        </td>
                        <td>{{$item->status}}</td>
                        <td>{{$item->created_at}}</td>
                        <td>
                            <div class=" d-flex gap-1 flex-wrap">
                                @if ($item->status !== 'delivered')                                        
                                    <button class="btn border border-1 border-info btn-secondary"
                                        wire:click="updatePending('{{$item->uuid}}')">Pending</button>
                                    <button class="btn border border-1 border-info btn-primary"
                                        wire:click="updateProcessing('{{$item->uuid}}')">Processing</button>
                                    <button class="btn border border-1 border-info btn-info"
                                        wire:click="updateShipped('{{$item->uuid}}')">Shipped</button>
                                    {{-- <button class="btn border border-1 border-info btn-success"
                                        wire:click="updateDelivered('{{$item->uuid}}')">Delivery</button> --}}
                                    <button class="btn border border-1 border-info btn-danger"
                                        wire:confirm='Are you sure you want to calcle this Order?'
                                        wire:click="updateCanceled('{{$item->uuid}}')">cancle</button>
                                    @endif
                            </div>
                            <div>
                                <a class="btn" href="{{route('orders.details',$item->uuid)}}">Details</a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            @else                
                <tbody>
                    @foreach ($this->orderList() as $item)                    
                        <tr wire:key='{{$item->uuid}}'>
                            <td>{{$loop->index + 1}}</td>
                            <td>
                                <div>
                                    <b>Sub total</b> <span> {{$item->subtotal}}</span><br>
                                    <b>Discount</b> <span> - {{$item->discount}}</span><br>
                                    <b>Tax</b> <span> {{$item->tax}}</span><br>
                                    <b>Shipping Cost</b> <span> {{$item->shipping_cost}}</span><br>
                                    <b>Total</b> <span> {{$item->total}}</span><br>
                                </div>
                            </td>
                            <td>
                                @if ($item->shipping)                                
                                    <div>
                                        <b>Name:</b> <span>{{$item?->shipping?->name}}</span><br>
                                        <b>Phone:</b> <span>{{$item?->shipping?->phone}}</span><br>
                                        <b>Email:</b> <span>{{$item?->shipping?->email}}</span><br>
                                        <b>Address:</b> <span>{{$item?->shipping?->address}}</span><br>
                                        <b>City:</b> <span>{{$item?->shipping?->city}}</span><br>
                                        <b>Zip:</b> <span>{{$item?->shipping?->zip}}</span><br>
                                        <b>State:</b> <span>{{$item?->shipping?->state}}</span><br>
                                        <b>Country:</b> <span>{{$item?->shipping?->country}}</span><br>
                                    </div>
                                @else
                                    <div>
                                        <b>Name:</b> <span>{{$item?->name}}</span><br>
                                        <b>Phone:</b> <span>{{$item?->phone}}</span><br>
                                        <b>Email:</b> <span>{{$item?->email}}</span><br>
                                        <b>Address:</b> <span>{{$item?->address}}</span><br>
                                        <b>City:</b> <span>{{$item?->city}}</span><br>
                                        <b>Zip:</b> <span>{{$item?->zip}}</span><br>
                                        <b>State:</b> <span>{{$item?->state}}</span><br>
                                        <b>Country:</b> <span>{{$item?->country}}</span><br>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <b>Name:</b> <span>{{$item?->name}}</span><br>
                                    <b>Phone:</b> <span>{{$item?->phone}}</span><br>
                                    <b>Email:</b> <span>{{$item?->email}}</span><br>
                                    <b>Address:</b> <span>{{$item?->address}}</span><br>
                                    <b>City:</b> <span>{{$item?->city}}</span><br>
                                    <b>Zip:</b> <span>{{$item?->zip}}</span><br>
                                    <b>State:</b> <span>{{$item?->state}}</span><br>
                                    <b>Country:</b> <span>{{$item?->country}}</span><br>
                                    <b>IP:</b> <span>{{$item?->user_ip}}</span><br>
                                    <b>UserName:</b> <span>{{$item?->user?->username}}</span><br>

                                </div>
                            </td>
                            <td>{{$item->status}}</td>
                            <td>{{$item->created_at}}</td>
                            <td>
                                <div class=" d-flex gap-1 flex-wrap">
                                    @if ($item->status !== 'delivered')
                                        <button class="btn border border-1 border-info btn-secondary" wire:click="updatePending('{{$item->uuid}}')">Pending</button>
                                        <button class="btn border border-1 border-info btn-primary" wire:click="updateProcessing('{{$item->uuid}}')">Processing</button>
                                        <button class="btn border border-1 border-info btn-info" wire:click="updateShipped('{{$item->uuid}}')">Shipped</button>
                                        {{-- <button class="btn border border-1 border-info btn-success" wire:click="updateDelivered('{{$item->uuid}}')">Delivery</button> --}}
                                        <button class="btn border border-1 border-info btn-danger" wire:confirm='Are you sure you want to calcle this Order?' wire:click="updateCanceled('{{$item->uuid}}')" >cancle</button>
                                    @endif
                                </div>
                                <div>
                                    <a class="btn" href="{{route('orders.details',$item->uuid)}}">Details</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="7" class=" text-center">
                            <div class="pagination">
                                {{$this->orderList()->links()}}
                            </div>
                        </td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</section>