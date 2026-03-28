<?php

use Livewire\Component;
use App\Models\slide_baner;
use App\Models\Category;
use App\Models\promotion_baner;
use App\Models\Product;
use App\Models\on_sale;
use App\Models\Product_Brand;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Carbon\Carbon;
use Illuminate\Support\Facades\Request;

new class extends Component
{
    
    
    public $slide_baner, $category,$promotion_baner;

  

    

    public function mount(){
        $this->slide_baner = slide_baner::inRandomOrder()->limit(3)->get();
        $this->category = Category::where('parent_id',null)->inRandomOrder()->limit(4)->get();
        $this->promotion_baner = promotion_baner::inRandomOrder()->limit(1)->get();
        

        
    }

    

    


};
?>

<main class="secondary-bg pb-5 pb-lg-0 default">
    
    <!-- brand promotion baner -->
    @island
    <section>
        <div class="container primary-bg">
            <div>
                <div class="brand_slid splide" aria-label="Splide Basic HTML Example">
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

        @push('scripts')       
        <script>
           new Splide(".brand_slid", {
            type: "loop",
            perPage: 1,
            perMove: 1,
            drag: "free",
            autoplay: true,
            gap: "1rem",
            }).mount();
        </script>
        @endpush
        
    </section>
    @endisland
    <!-- -/ brand promotion baner -->

    <!-- item heades -->
    @island
    <section class="py-2">
        <div class="container">
            <div class="row">
                @foreach ($category as $item)
                    <div class="col-6 col-sm-3 p-1">
                        <a class="un-link d-block" href="{{route('category.product',$item->slug)}}"><img class="img-full" src="{{route('img',$item->image)}}"
                                alt="{{$item->name}}" /></a>
                    </div>
                @endforeach

                
            </div>
        </div>
    </section>
    @endisland
    <!-- item heades -->

    <!-- banar -->
    @island
    <section class="py-2">
        <div class="container">
            <a href="" class="baner_img un-link d-block">
                <img class="img-full" src="{{route('img',$promotion_baner->first()?->img)}}" alt="promotion" />
            </a>
        </div>
    </section>
    @endisland
    <!-- -/ banar -->

    <!-- best seller -->
    @island
        <livewire:utility.best_seller />
    @endisland
    <!-- -/ best seller -->

    <!-- new aribal -->       
        <livewire:utility.brands_latest_products />
    <!-- -/ new aribal -->

    <!-- collactions -->
    @island
    <section class="primary-color py-3">
        <div class="container">
            <div class=" py-1">
                <div class="h1">Best Products</div>
            </div>

            <div class="row g-3">
                <div class=" col-md-6">
                    <livewire:utility.shop_now_card img='/img/cat-3.jpg' head="North Star Curated" desc="Here goes the trendiest lifestyle sneakers to redefine all your moves! Ensuring a look brimming with coolness." link='#' />
                </div>
                <div class=" col-md-6">
                    <livewire:utility.shop_now_card img='/img/cat-3.jpg' head="North Star Curated" desc="Here goes the trendiest lifestyle sneakers to redefine all your moves! Ensuring a look brimming with coolness." link='#' />
                </div>
            </div>

        </div>
    </section>
    @endisland
    <!-- -/ collactions -->

    <!-- On sale -->
    @island
        <livewire:utility.onsale_products />
    @endisland
    <!-- -/ On sale -->

    

</main>

