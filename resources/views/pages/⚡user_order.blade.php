<?php

use Livewire\Component;
use App\Models\order;

new class extends Component
{
    public $search;

    public function orders(){
        return order::when(!$this->search,function($q){
            $q->where('user_id',Auth::user()->id);
            $q->orWhere('email',Auth::user()->email);
            $q->orWhere('phone',Auth::user()->phone);
        })
        ->when($this->search,function($q){
            $q->where('uuid',$this->search);
        })
        ->orderBy('created_at','DESC')
        ->with('shipping')->paginate(6);
    }

    public function mount(){
        // dd(Auth::user()->orders);
    }
};
?>

<main class="secondary-bg pb-5 pb-lg-0 default">

    <!-- page Head -->
    <section class="container-fluid text-center py-5 primary-color">
        <div class="kodchasan-regular h2">Your orders</div>
        <div class="kodchasan-medium fs-18">Home / Orders</div>
    </section>
    <!-- -/ page Head -->

    <section class=" container">

        <div class=" search_input_box w-50">
            <input type="search" wire:model.live.debounce.700ms="search" placeholder="search"
                class="w-100 p-2 fs-16 kodchasan-regular">
        
        </div>

        <table class="table table-striped primary-color">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Order Details</th>
                    <th>Shipping Address</th>
                    <th>Billing Address</th>
                    <th>Status</th>
                    <th>Order Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($this->orders() as $item) 

                    <tr wire:key='{{$item->uuid}}'>
                        <td>{{$loop->index + 1}}</td>
                        <td>
                            <div>
                                <b>Order Id: </b> <span class=" text-decoration-underline"> {{$item->uuid}}</span><br>
                                <b>Sub total: </b> <span> {{$item->subtotal}}</span><br>
                                <b>Discount: </b> <span> - {{$item->discount}}</span><br>
                                <b>Tax: </b> <span> {{$item->tax}}</span><br>
                                <b>Shipping Cost: </b> <span> {{$item->shipping_cost}}</span><br>
                                <b>Total: </b> <span> {{$item->total}}</span><br>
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
                        <td><a href="{{route('user.order.details',$item->uuid)}}">Details</a></td>
                    </tr>
                @endforeach
            </tbody>

        </table>
    </section>
    

</main>