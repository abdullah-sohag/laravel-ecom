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


<section class="container my-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h1 primary-color kodchasan-medium">Best sale</h2>
    </div>

    <div id="best_slid" class="swiper">
        <!-- Additional required wrapper -->
        <div class="swiper-wrapper">
            <!-- Slides -->
            @foreach ($this->best_sale_products() as $item)                
                <div class="swiper-slide center-flex pb-3">
                    <livewire:utility.single_product_cart wire:key='best-{{$item->id}}-{{$loop->index}}' :item="$item" />
                </div>
            @endforeach
            
        </div>
        <!-- If we need pagination -->
        <div id="best_swiper_pagination" class="swiper-pagination"></div>
    
        <!-- If we need navigation buttons -->
        <div id="best_swiper_button_prev" class="swiper-button-prev"></div>
        <div id="best_swiper_button_next" class="swiper-button-next"></div>
    
        <!-- If we need scrollbar -->
        {{-- <div class="swiper-scrollbar"></div> --}}
    </div>
</section>

@script
<script>
    const swiper_best_p = new Swiper('#best_slid', {
        slidesPerView: 1,
        spaceBetween: 4,
        speed: 600,
        centerInsufficientSlides: true,
        normalizeSlideIndex: false,
        loop: true,
        navigation: {
        nextEl: "#best_swiper_button_next",
        prevEl: "#best_swiper_button_prev"
        },
        pagination: {
            el: "#best_swiper_pagination",
            clickable: true
        },
        autoplay: {
            delay: 3000,
            pauseOnMouseEnter: true
        },
        breakpoints: {
            // when window width is >= 576px
            576: {
                slidesPerView: 2,
            },
            // when window width is >= 769px
            769: {
                slidesPerView: 3,
            },
            // when window width is >= 992px
            992: {
                slidesPerView: 3,
            }
        }
    });
</script>
@endscript