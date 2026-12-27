<?php

use Livewire\Component;
use App\Models\Category;
use App\Models\promotion_baner;
use App\Models\Product;


new class extends Component
{   
    public $category,$promotion_baner,$randomProduct;

    

    public function mount(){        
        $this->category = Category::where('parent_id',null)->inRandomOrder()->limit(4)->get();
        $this->promotion_baner = promotion_baner::inRandomOrder()->limit(1)->get(); 
        $this->randomProduct = Product::inRandomOrder()->take(2)->get();    
    }
};
?>

<main class="secondary-bg pb-5 pb-lg-0 default after_bg">
    
    <!-- brand promotion baner -->
    <livewire:utility.promotion_baner />
    <!-- -/ brand promotion baner -->

    <!-- item heades -->
    @island
    <section class="py-2">
        <div class="container">
            <div class="row">
                @foreach ($category as $item)
                    <div class="col-6 col-sm-3 p-1">
                        <a class="un-link d-block" href="{{route('category.product',$item->slug)}}"><img class="img-full" src="{{asset('storage/'.$item->image)}}"
                                alt="{{$item->name}}" /></a>
                    </div>
                @endforeach

                
            </div>
        </div>
    </section>
    @endisland
    <!-- item heades -->

    <!-- banar -->
    
    <section class="py-2">
        <div class="container">
            <a href="" class="baner_img un-link d-block overflow-hidden">
                <img class=" w-100 h-100" src="{{asset('storage/'.$promotion_baner->first()?->img)}}" alt="promotion" />
            </a>
        </div>
    </section>
    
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
                <div class="h1 kodchasan-medium">Best Products</div>
            </div>

            <div class="row g-3">
                @foreach ($randomProduct as $item)                    
                    <div class=" col-md-6">
                        <livewire:utility.shop_now_card img="{{asset('storage/'.$item->img)}}" head="{{$item->name}}" desc="{{$item->short_description}}" link="{{route('product.details',$item->slug)}}" />
                    </div>
                @endforeach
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


