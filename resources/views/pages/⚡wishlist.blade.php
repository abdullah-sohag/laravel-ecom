<?php

use Livewire\Component;
use Soap\ShoppingCart\Facades\ShoppingCart;
use App\Models\Product;
use App\Models\shopping_cart;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

new class extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $saveWishList = [];

    #[On('wishlist-counter')]
    public function productlist(){
        return Product::whereIn("id",ShoppingCart::instance('wishlist')->content()->pluck('id'))->paginate(2);;
    }

    public function addToDb(){
        if (Auth::user()) {
                if (DB::table('shopping_carts')->where('identifier',Auth::user()->email)->first()) {
                    ShoppingCart::instance('wishlist')->merge(Auth::user()->email);
                    DB::table('shopping_carts')->where('identifier',Auth::user()->email)->delete();                    
                    ShoppingCart::instance('wishlist')->store(Auth::user()->email);
                } else {
                    ShoppingCart::instance('wishlist')->store(Auth::user()->email);
                    }
                    $this->dispatch("swal.alete", title: 'Success', message: "Save successfully", icon: 'sucess');
                
            }else {
                $this->dispatch("swal.alete", title: 'Ops', message: "please login", icon: 'sucess');
        }
    }

    public function restoreFavorite(){
        if (Auth::user()) {
            if (ShoppingCart::instance('wishlist')->content()->count()) {

                ShoppingCart::instance('wishlist')->merge(Auth::user()->email);
                DB::table('shopping_carts')->where('identifier',Auth::user()->email)->delete();
            } else {
                ShoppingCart::instance('wishlist')->restore(Auth::user()->email);
            }
            $this->dispatch("swal.alete", title: 'Ops', message: "Restore success", icon: 'sucess');
        }
    }

    public function mount(){
        $this->productlist();
        
    }
};
?>

<main class="secondary-bg pb-5 pb-lg-0 default primary-color kodchasan-regular">
    <!-- page Head -->
    <section class="container-fluid text-center py-5 primary-color">
        <div class="kodchasan-regular h2">Wish list</div>
        <div class="kodchasan-medium fs-18">Home / Wishlist</div>
    </section>
    <!-- -/ page Head -->

    <!-- wishlist item -->
    <section>
        <div class=" container">
            <div>
                @auth
                <div>
                    @if (ShoppingCart::instance('wishlist')->content()->count())                        
                        <button wire:click="addToDb">Save your Wishlist</button>
                    @endif
                    @if (DB::table('shopping_carts')->where('identifier',Auth::user()->email)->first())                        
                        <button wire:click="restoreFavorite">Restore your Wishlist</button>
                    @endif

                </div>                    
                @endauth
            </div>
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