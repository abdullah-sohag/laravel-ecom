<?php

use Livewire\Component;
use App\Models\on_sale;
use Carbon\Carbon;
use Livewire\Attributes\On;
use App\Models\Product;

new class extends Component
{
    public $is_on_sale_date, $on_sale_date, $is_on_sale_status, $perPage, $perPageM, $perPageS;

    

    public function onsale_products(){    
    
        if ($this->is_on_sale_date && $this->is_on_sale_status) {
            return Product::where('isActive','1')
            ->whereHas('product2sku',function($q){
                $q->where('sales_price', '>', 0);
            })
            ->with('product2sku')
            ->inRandomOrder()
            ->get()
            ->take(10)
            ;
        } else {
            return [];
        }  
    
    }

    public function mount(){

        $on_sale = on_sale::first();
        $this->on_sale_date = $on_sale?->sale_date;
        $this->is_on_sale_date = (strtotime($on_sale?->sale_date) > strtotime(Carbon::now()));
        $this->is_on_sale_status = $on_sale?->status;

        
    }
};
?>


<section class="container my-5 secondary-bg primary-bg">
    @if ($this->is_on_sale_date && $this->is_on_sale_status)
        <div>

            

            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h1 primary-color kodchasan-medium">On Sale Products</h2>


            </div>

            <div id="onTimer" time="{{Carbon::parse($this->on_sale_date)->toIso8601String()}}" class=" my-3 p-1 center-flex">
            
                <div class=" d-flex gap-2">
                    <div class=" kodchasan-regular fs-16"><span class=" h1" id="day"></span>Days</div>
                    <div class=" kodchasan-regular fs-16"><span class="h1">:</span> <span class=" h1" id="hrs"></span>Hrs
                    </div>
                    <div class=" kodchasan-regular fs-16"><span class="h1">:</span> <span class=" h1" id="mins"></span>Mins
                    </div>
                    <div class=" kodchasan-regular fs-16"><span class="h1">:</span> <span class=" h1" id="secs"></span>Secs
                    </div>
                </div>
            
            </div>

            
            <div id="swiper_onsale" class="swiper">
                <!-- Additional required wrapper -->
                <div class="swiper-wrapper">
                    <!-- Slides -->
                    @foreach ($this->onsale_products() as $item)
                    <div class="swiper-slide center-flex pb-3">
                        <livewire:utility.single_product_cart wire:key='onsale-{{$item->id}}-{{$loop->index}}' :item="$item" />
                    </div>
                    @endforeach
            
                </div>
                <!-- If we need pagination -->
                <div id="onsale_swiper_pagination" class="swiper-pagination"></div>
            
                <!-- If we need navigation buttons -->
                <div id="onsale_swiper_button_prev" class="swiper-button-prev"></div>
                <div id="onsale_swiper_button_next" class="swiper-button-next"></div>
            
                <!-- If we need scrollbar -->
                {{-- <div class="swiper-scrollbar"></div> --}}
            </div>

            

        </div>

        @script
        <script>
            const swiper_onsale = new Swiper('#swiper_onsale', {
                slidesPerView: 1,
                spaceBetween: 4,
                speed: 600,
                centerInsufficientSlides: true,
                normalizeSlideIndex: false,
                loop: true,
                navigation: {
                    nextEl: "#onsale_swiper_button_next",
                    prevEl: "#onsale_swiper_button_prev"
                },
                pagination: {
                    el: "#onsale_swiper_pagination",
                    clickable: true
                },
                autoplay: {
                    delay: 2300,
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
        
            const timer = document.querySelector("#onTimer").getAttribute('time');
            const targateDate = new Date(timer).getTime();
            
            const countDay = document.querySelector("#day");
            const countHrs = document.querySelector("#hrs");
            const countMin = document.querySelector("#mins");
            const countSec = document.querySelector("#secs");
            
            function countTime(){
            let currentDate = new Date().getTime();
            let distance = targateDate - currentDate;
            
            let days = Math.floor(distance / (1000 * 60 * 60 * 24));
            let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            let seconds = Math.floor((distance % (1000 * 60)) / 1000);
            
            countDay.innerHTML = days;
            countHrs.innerHTML = hours;
            countMin.innerHTML = minutes;
            countSec.innerHTML = seconds;
            
            if (distance < 0) { countDay.innerHTML='00' ; countHrs.innerHTML='00' ; countMin.innerHTML='00' ;
                countSec.innerHTML='00' ; } } setInterval(countTime,1000);
        </script>
        @endscript
    @endif
</section>



