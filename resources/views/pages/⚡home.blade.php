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
    
    
    public $slide_baner, $category,$promotion_baner, $brands, $select_brand, $on_sale_date, $is_on_sale_date, $is_on_sale_status;

    public function brandSelect($id){
        $this->select_brand = $id;
        $this->call_new_p_slid();
        
    }

    
    public function call_new_p_slid(){        
        $splidCount = count($this->latest_product());
        $this->dispatch(
            "newaribal.splid",
            perPage: $splidCount>2 ? 3:$splidCount,
            perPageM: $splidCount>1 ? 2:$splidCount,
            perPageS: $splidCount>0 ? 1:$splidCount,
        );
    }

    public function call_onsale_p_slid(){
        $splidCount = count($this->onsale_products());
        $this->dispatch(
            "onSale.splid",
            perPage: $splidCount>2 ? 3:$splidCount,
            perPageM: $splidCount>1 ? 2:$splidCount,
            perPageS: $splidCount>0 ? 1:$splidCount,
        );
    }

    public function mount(){
        $this->slide_baner = slide_baner::inRandomOrder()->limit(3)->get();
        $this->category = Category::where('parent_id',null)->inRandomOrder()->limit(4)->get();
        $this->promotion_baner = promotion_baner::inRandomOrder()->limit(1)->get();
        $this->brands = Product_Brand::inRandomOrder()->limit(5)->get();

        $on_sale = on_sale::first();
        $this->on_sale_date = $on_sale?->sale_date;
        $this->is_on_sale_date = (strtotime($on_sale?->sale_date) > strtotime(Carbon::now()));
        $this->is_on_sale_status = $on_sale?->status;
        
    }

    

    #[Computed]
    public function latest_product(){
        return Product::where('isActive','1')
        ->orderBy('created_at','DESC')
        ->whereHas('product2sku',function($q){
            $q->where('quantity','>',2);
        })
        ->when($this->select_brand,function($q){
            $q->where('brand_id',$this->select_brand);
        })
        ->get()
        ->take(6);
    }

    public function onsale_products(){

        

        if ($this->is_on_sale_date && $this->is_on_sale_status) {
            return Product::where('isActive','1')
            ->whereHas('product2sku',function($q){
                $q->where('sales_price', '>', 0);
            })
            ->inRandomOrder()
            ->get()
            ->take(10)
            ;
        } else {
            return [];
        }
        
        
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
    <section class="primary-color py-2">
        <div class="container">
            <div class=" py-1">
                <div class="h1">Best Seller</div>
            </div>

            <div>
                <div class="best_slid splide" aria-label="Splide Basic HTML Example">
                    <div class="splide__track">
                        <ul class="splide__list">

                            <li class="splide__slide center-flex">
                                <livewire:utility.product_card  />
                            </li>
                            
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <script>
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
        </script>
    </section>
    @endisland
    <!-- -/ best seller -->

    <!-- new aribal -->   
        <section x-init="$wire.call_new_p_slid()" class="primary-color py-3">
            <div class="container">
                <div class=" py-1">
                    <div class="h1">New Products</div>
                </div>

                <div class=" py-2 px-1">
                    <div class="aribal_categorys">
                        <button wire:click="brandSelect('')"
                                class=" btn primary-color kodchasan-medium fs-16 border-1 border-danger shadow"> All </button>
                        @foreach ($brands as $item)                        
                            <button wire:key='{{$item->id}}' wire:click="brandSelect({{$item->id}})" class=" btn primary-color kodchasan-medium fs-16 border-1 border-danger shadow"> {{$item->brand}} </button>
                        @endforeach
                        
                    </div>
                </div>

                <div>
                    <div id="newProduct" class="new_product_slid splide" aria-label="Splide Basic HTML Example">
                        <div class="splide__track">
                            <ul class="splide__list">
                                @forelse ($this->latest_product() as $item)
                                    <li wire:key="{{$item->id}}" class="splide__slide center-flex">
                                        <livewire:utility.product_card  
                                            :id="$item->id" 
                                            :img="route('img',$item->img)"
                                            :name="$item->name" product_link="{{route('product.details',$item->slug)}}" 
                                            :sku="$item->product2sku"
                                            :brand="$item->brand" 
                                        />
                                    </li>
                                @empty
                                    <h4>There is no product</h4>
                                @endforelse
                                                        
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            @push('scripts')                
            <script>
                
                
                document.addEventListener('newaribal.splid',e=>{
                   
                    new Splide("#newProduct", {
                        type: "loop",
                        perPage: e.detail.perPage,
                        perMove: 1,
                        drag: "free",
                        autoplay: false,
                        gap: "1rem",
                        breakpoints: {
                            576: {
                                perPage: e.detail.perPageS,
                            },
                            769: {
                                perPage: e.detail.perPageM,
                            },
                        },
                    }).mount();
                })

            
            
            </script>
            @endpush
        
        </section>   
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
        @if ($this->is_on_sale_date && $this->is_on_sale_status)            
            <section x-init="$wire.call_onsale_p_slid()" class="primary-color py-3">
                <div class="container">

                    <div class=" py-1">
                        <div class="h1">On Sale Products</div>
                    </div>

                    <div id="onTimer" time="{{Carbon\Carbon::parse($this->on_sale_date)->toIso8601String()}}" class=" my-3 p-1 center-flex">

                        <div class=" d-flex gap-2">
                            <div class=" kodchasan-regular fs-16"><span class=" h1" id="day"></span>Days</div>
                            <div class=" kodchasan-regular fs-16"><span class="h1">:</span> <span class=" h1" id="hrs"></span>Hrs</div>
                            <div class=" kodchasan-regular fs-16"><span class="h1">:</span> <span class=" h1" id="mins"></span>Mins</div>
                            <div class=" kodchasan-regular fs-16"><span class="h1">:</span> <span class=" h1" id="secs"></span>Secs</div>
                        </div>

                    </div>

                    <div>
                        <div id="onSale" class="new_product_slid splide" aria-label="Splide Basic HTML Example">
                            <div class="splide__track">
                                <ul class="splide__list">
                                    
                                @forelse ($this->onsale_products() as $item)                                   
                                        <li wire:key="{{$item->id}}" class="splide__slide center-flex">
                                            <livewire:utility.product_card 
                                                :id="$item->id" 
                                                :img="route('img',$item->img)"
                                                :name="$item->name" 
                                                product_link="{{route('product.details',$item->slug)}}" 
                                                :sku="$item->product2sku"
                                                :brand="$item->brand"
                                            />
                                        </li>
                                @empty
                                        <h5>There is no products abailable</h5>
                                @endforelse
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>

                <script>
                    document.addEventListener('onSale.splid',e=>{
                                new Splide("#onSale", {
                                    type: "loop",
                                    perPage: e.detail.perPage ,
                                    perMove: 1,
                                    drag: "free",
                                    autoplay: false,
                                    gap: "1rem",
                                    breakpoints: {
                                        576: {
                                            perPage: e.detail.perPageS,
                                        },
                                        769: {
                                            perPage: e.detail.perPageM,
                                        },
                                    },
                                }).mount();
                            })
                
                        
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

                        if (distance < 0) {
                            countDay.innerHTML = '00';
                            countHrs.innerHTML = '00';
                            countMin.innerHTML = '00';
                            countSec.innerHTML = '00';
                        }

                        }
                        
                        setInterval(countTime,1000);
                </script>
                
            </section>
        @endif
    @endisland
    <!-- -/ On sale -->

    

</main>

