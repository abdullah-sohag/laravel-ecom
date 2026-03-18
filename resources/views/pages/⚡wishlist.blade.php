<?php

use Livewire\Component;
use Soap\ShoppingCart\Facades\ShoppingCart;
use App\Models\Product;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    #[On('wishlist-counter')]
    public function productlist(){
        return Product::whereIn("id",ShoppingCart::instance('wishlist')->content()->pluck('id'))->paginate(2);;
    }

    public function mount(){
        $this->productlist();
        
    }
};
?>

<main class="secondary-bg pb-5 pb-lg-0 default">
    
    <!-- page Head -->
    <section class="container-fluid text-center py-5 primary-color">
        <div class="kodchasan-regular h2">Wish list</div>
        <div class="kodchasan-medium fs-18">Home / Wishlist</div>
    </section>
    <!-- -/ page Head -->

    <!-- wishlist item -->
    <section>
        <div class=" container">
            <div class=" d-flex flex-wrap gap-2 justify-content-center align-items-center">
            
                @forelse ($this->productlist() as $item)
            
                <livewire:utility.product_card 
                    wire:key='{{$item->id}}' 
                    :id="$item->id" 
                    :img="route('img',$item->img)"
                    :name="$item->name" product_link="{{route('product.details',$item->slug)}}" 
                    :sku="$item->product2sku"
                    :brand="$item->brand" />
                @empty
                <div>
                    here is no product abailable
                </div>
                @endforelse
            
            </div>

            <div class="pagination center-flex mt-2">
                {{$this->productlist()->links()}}
            </div>
        </div>
    </section>
    <!-- -/wishlist item -->

</main>