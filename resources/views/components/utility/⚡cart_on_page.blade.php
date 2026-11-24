<?php

use Livewire\Component;
use Soap\ShoppingCart\Facades\ShoppingCart;
use Livewire\Attributes\On;

new class extends Component
{
   
    public function remov_cart($rw_id){
        $cart = ShoppingCart::instance('default');
        $id = $cart->search(function($cartItem,$rowId) use ($rw_id) {return $rowId == $rw_id;})?->first()?->options->product_id;        
        $cart->remove($rw_id);
        $this->cart_items_num = ShoppingCart::instance('default')->content()->count();
        $this->dispatch('cart-counter');
        $this->dispatch('cart_check-'.$id);
    }

    #[On('cart-items')]
    public function cartItems(){
        return ShoppingCart::instance('default')->content();
    }

   
};
?>


    
        <div>
            <div class="center-flex">

                <button onclick="cartContents()" class="btn kodchasan-regular fs-15 primary-color secondary-bg">
                    <span class="d-inline-block icon_holdr">
                        <svg width="100%" height="100%" fill="currentColor" class="bi bi-x" viewBox="0 0 16 16">
                            <path
                                d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708">
                            </path>
                        </svg>
                    </span>
                    close
                </button>

            </div>
            <div class="h2 kodchasan-medium fs-18 text-capitalize text-center border-1 border-bottom p-2 primary-color">
                shopping cart
            </div>




            <div>
                <!-- product items -->
                <div class=" secondary-bg">



                    @forelse ($this->cartItems() as $item)
                    <div class=" d-flex align-items-center gap-1 my-1">
                        <div class="on_cart_img">
                            {{-- <img class=" img-full" src="{{asset('storage/'.$item->options->img)}}" alt=""> --}}
                            <img class=" img-full" src="{{ asset($item->options->img)}}" alt="">
                        </div>
                        <div>
                            <p class="m-0 p-0 kodchasan-regular primary-color">{{$item->name}}</p>
                            <ul class=" list-group m-0 p-0 kodchasan-regular unstyle-list primary-color">
                                <li>
                                    <b>Code: </b> <span>{{$item->options->sku}}</span>
                                </li>
                                @foreach ($item->options->attr as $v=>$k)
                                <li>
                                    <b>{{$v}}:</b> <span>{{$k}}</span>
                                </li>
                                @endforeach

                                <li>
                                    {{$item->qty}}*{{$item->price}}
                                </li>

                            </ul>
                        </div>
                        <span wire:click="remov_cart('{{$item->rowId}}')" class="btn kodchasan-medium primary-color fs-16">-</span>
                    </div>
                    @empty
                    <div class="center-flex p-4 kodchasan-regular fs-16">
                        your cart is empty
                    </div>
                    @endforelse



                </div>
                <!-- product items -->

                <div class=" px-2 mt-2 kodchasan-regular primary-color secondary-bg d-flex justify-content-between">
                    <b>Total</b>
                    <span class="amount">{{ShoppingCart::instance('default')->subtotal()}}</span>
                </div>

                <div class=" d-flex flex-column  gap-2 p-2">
                    {{-- <button class=" btn kodchasan-bold fs-18 px-4 py-2 text-center bg-primary">Check out
                        now</button> --}}
                    <a href="{{route('shopping.cart')}}"
                        class=" btn kodchasan-bold fs-18 px-4 py-2 text-center bg-info">View
                        Cart</a>
                </div>
            </div>

        </div>
    
    
