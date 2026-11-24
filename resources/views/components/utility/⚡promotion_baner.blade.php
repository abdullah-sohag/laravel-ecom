<?php

use Livewire\Component;
use App\Models\slide_baner;

new class extends Component
{
    public $slide_baner;
    
    public function mount(){
        $this->slide_baner = slide_baner::inRandomOrder()->limit(3)->get();
    }

    
};
?>

<section>
    <div class="container primary-bg">
        <div>

            

            <div id="swiper_promotion_baner" class="swiper">
                <!-- Additional required wrapper -->
                <div class="swiper-wrapper">
                    <!-- Slides -->
                    @foreach ($this->slide_baner as $item)
                    <div class="swiper-slide center-flex">
                        <a href="{{$item->url}}" class="brand_carosel d-block un-link w-100 h-100">
                            <img class="img-full" src="{{asset('storage/'.$item->img)}}" alt="{{$item->img}}" />
                        </a>
                    </div>
                    @endforeach
            
                </div>
                <!-- If we need pagination -->
                <div id="promotion_baner_swiper_pagination" class="swiper-pagination"></div>
            
                <!-- If we need navigation buttons -->
                <div id="promotion_baner_swiper_button_prev" class="swiper-button-prev"></div>
                <div id="promotion_baner_swiper_button_next" class="swiper-button-next"></div>
            
                <!-- If we need scrollbar -->
                {{-- <div class="swiper-scrollbar"></div> --}}
            </div>

        </div>
    </div>

    
</section>

@script
<script>
    const swiper_promotion = new Swiper('#swiper_promotion_baner', {
        slidesPerView: 1,
        spaceBetween: 4,
        speed: 600,
        centerInsufficientSlides: true,
        normalizeSlideIndex: false,
        loop: true,
        navigation: {
            nextEl: "#promotion_baner_swiper_button_next",
            prevEl: "#promotion_baner_swiper_button_prev"
        },
        pagination: {
            el: "#promotion_baner_swiper_pagination",
            clickable: true
        },
        autoplay: {
            delay: 2800,
            pauseOnMouseEnter: true
        },
        
    });
    
    
</script>
@endscript