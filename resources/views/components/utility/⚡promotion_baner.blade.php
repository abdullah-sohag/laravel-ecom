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
            <div class="promotion_slid splide" aria-label="Splide Basic HTML Example">
                <div class="splide__track">
                    <ul class="splide__list">

                        @foreach ($slide_baner as $item)

                        <li class="splide__slide">
                            <a href="{{$item->url}}" class="brand_carosel d-block un-link">
                                <img class="img-full" src="{{route('img',$item->img)}}" alt="{{$item->img}}" />
                            </a>
                        </li>
                        @endforeach

                    </ul>
                </div>
            </div>
        </div>
    </div>

    @script
    <script>
        let activePromotionSlid = true;
        function promotionSlid(){
            if (activePromotionSlid) {
                new Splide(".promotion_slid", {
                type: "loop",
                perPage: 1,
                perMove: 1,
                drag: "free",
                autoplay: true,
                gap: "1rem",
                }).mount();

                activePromotionSlid = false;
            }
        }
        document.addEventListener('livewire:navigated',()=>{
            promotionSlid()
        })
        
    </script>
    @endscript

</section>