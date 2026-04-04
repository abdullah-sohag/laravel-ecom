<?php

use Livewire\Component;
use Soap\ShoppingCart\Facades\ShoppingCart;
use Livewire\Attributes\On;

new class extends Component
{
    public $cart_items_num;

    #[On('cart-counter')]
    public function cart_items_num_get(){
        $this->cart_items_num = ShoppingCart::instance('default')->content()->count();
    }

    public function mount(){
        $this->cart_items_num_get();
    }
};
?>

<div>
    <span wire:show="cart_items_num > 0"
        class="position-absolute kodchasan-regular primary-color fs-16 px-2 py-1">{{$this->cart_items_num}}</span>
</div>