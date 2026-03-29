<?php

use Livewire\Component;
use App\Models\Product;

new class extends Component
{
    public function best_sale_products(){
        return Product::whereHas('product2sku',function($q){
            $q->where('regular_price','>',0);                       
        })
        ->withCount('orders')
        ->orderBy('orders_count','desc')
        ->take(5)
        ->get();        
    }

   

    
};
?>

<section class="primary-color py-2">
    <div class="container">
        <div class=" py-1">
            <div class="h1">Best Seller</div>
        </div>

        <div>
            <div class="best_slid splide" aria-label="Splide Basic HTML Example">
                <div class="splide__track">
                    <ul class="splide__list">
                        
                        @foreach ($this->best_sale_products() as $item)
                            <li class="splide__slide center-flex">
                                <livewire:utility.product_card
                                    :id="$item->id" 
                                    :img="route('img',$item->img)"
                                    :name="$item->name" product_link="{{route('product.details',$item->slug)}}" 
                                    :sku="$item->product2sku"
                                    :brand="$item->brand"
                                />
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @script
    <script>
        let activeBestSlide = true;

        function bestSlide(){
            if (activeBestSlide) {  
            
                new Splide(".best_slid", {
                type: "loop",
                perPage: 3 ,
                perMove: 1,
                drag: "free",
                autoplay: true,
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
            bestSlide()
        })
        
    </script>
    @endscript
</section>