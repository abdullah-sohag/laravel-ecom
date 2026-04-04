<?php

use Livewire\Component;
use App\Models\Product;



new class extends Component
{
    
    public function best_sale_products(){
        return Product::where('isActive','1')
        ->whereHas('product2sku',function($q){
            $q->where('regular_price','>',0);                       
        })
        ->with('product2sku')
        ->withCount('orders')
        ->orderBy('orders_count','desc')
        ->take(5)
        ->get();        
    }

   

    
};
?>

<section class="primary-color py-3">
    
    <div class="container">
        <div class=" py-1">
            <div class="h1 kodchasan-medium">Best Seller</div>
        </div>

        <div>
            <div id="bestSlid" class="best_slid splide" >
                <div class="splide__track">
                    <ul class="splide__list">
                         
                        @foreach ($this->best_sale_products() as $item)
                            <li wire:key="splide-best-{{$item->id}}" class="splide__slide center-flex">
                                    <livewire:utility.single_product_cart
                                     wire:key='{{$item->id}}'
                                      :item="$item" />
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let activeBestSlide = true;
        
        
        function bestSlide(){
        if (activeBestSlide) {
        
        new Splide("#bestSlid", {
        type: "loop",
        perPage: 3 ,
        perMove: 1,
        drag: "free",
        autoplay: false,
        gap: "1rem",
        breakpoints: {
        576: {
        perPage: 1,
        },
        769: {
        perPage: 2,
        },
        },
        }).mount();
        
        activeBestSlide = false;
        }
        }
        
        document.addEventListener('livewire:navigated',()=>{
        })
        bestSlide()
    </script>
    @endpush
</section>

