<?php

use Livewire\Component;
use App\Models\Product;
use App\Models\Product_Brand;
use Livewire\Attributes\Computed;

new class extends Component
{
    public $select_brand, $brands;

    #[Computed]
    public function latest_product(){
        return Product::where('isActive','1')
        ->orderBy('created_at','DESC')
        ->whereHas('product2sku',function($q){
            $q->where('quantity','>',0);
        })
        ->when($this->select_brand,function($q){
            $q->where('brand_id',$this->select_brand);
        })
        ->with('product2sku')
        ->take(6)
        ->get();
    }

    // public function brandSelect($id){
    //     $this->select_brand = $id;
    //     $this->call_new_p_slid();
        
    // }

    // public function call_new_p_slid(){        
    //     $splidCount = count($this->latest_product());
    //     $this->dispatch(
    //         "newaribal.splid",
    //         perPage: $splidCount>2 ? 3:$splidCount,
    //         perPageM: $splidCount>1 ? 2:$splidCount,
    //         perPageS: $splidCount>0 ? 1:$splidCount,           
    //     );
    // }

    public function mount(){
        // $this->brands = Product_Brand::inRandomOrder()->limit(5)->get();
    }
};
?>


<section class="container my-5">
    <div>

        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h1 primary-color kodchasan-medium">New Products</h2>
        </div>

        <div id="latest_slide" class="swiper swiper_latest">
            <!-- Additional required wrapper -->
            <div class="swiper-wrapper">
                <!-- Slides -->
                @foreach ($this->latest_product() as $item)
                <div class="swiper-slide center-flex pb-3">
                    <livewire:utility.single_product_cart wire:key='latest-{{$item->id}}-{{$loop->index}}' :item="$item" />
                </div>
                @endforeach
        
            </div>
            <!-- If we need pagination -->
            <div id="latest_swiper_pagination" class="swiper-pagination"></div>
        
            <!-- If we need navigation buttons -->
            <div id="latest_swiper_button_prev" class="swiper-button-prev"></div>
            <div id="latest_swiper_button_next" class="swiper-button-next"></div>
        
            <!-- If we need scrollbar -->
            {{-- <div class="swiper-scrollbar"></div> --}}
        </div>

    </div>
</section>



@script
<script>
   const swiper_latest = new Swiper('#latest_slide', {
        slidesPerView: 1,
        spaceBetween: 4,
        speed: 600,
        centerInsufficientSlides: true,
        normalizeSlideIndex: false,
        loop: true,
        navigation: {
            nextEl: "#latest_swiper_button_next",
            prevEl: "#latest_swiper_button_prev"
        },
        pagination: {
            el: "#latest_swiper_pagination",
            clickable: true
        },
        autoplay: {
            delay: 3300,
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

