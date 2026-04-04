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

{{-- <section x-init="$wire.call_new_p_slid()"> --}}
<section>

    <div class="container">
        <div class=" py-1">
            <div class="h1 primary-color kodchasan-medium">New Products</div>
        </div>
    
        {{-- <div class=" py-2 px-1">
            <div class="aribal_categorys">
                <button wire:click="brandSelect('')"
                    class=" btn primary-color kodchasan-medium fs-16 border-1 border-danger shadow"> All </button>
                @foreach ($brands as $item)
                <button wire:key='{{$item->id}}' wire:click="brandSelect({{$item->id}})"
                    class=" btn primary-color kodchasan-medium fs-16 border-1 border-danger shadow"> {{$item->brand}}
                </button>
                @endforeach
    
            </div>
        </div> --}}
    
        <div>
            <div id="newProduct" class="new_product_slid splide" aria-label="Splide Basic HTML Example">
                <div class="splide__track">
                    <ul class="splide__list">
                        @forelse ($this->latest_product() as $item)
                        <li wire:key="splide-latest-{{$item->id}}" class="splide__slide center-flex">
                            {{-- <livewire:utility.product_card wire:key="product-{{$item->id}}" 
                                :id="$item->id" 
                                :img="route('img',$item->img)"
                                :name="$item->name" 
                                product_link="{{route('product.details',$item->slug)}}"
                                :sku="$item->product2sku" 
                                :brand="$item->brand" /> --}}

                                <livewire:utility.single_product_cart wire:key='{{$item->id}}' :item="$item" />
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
        let activeNewAribal = true;
        
        function newaribalSplid(){
        if (activeNewAribal) {
        new Splide("#newProduct", {
        type: "loop",
        perPage: 3,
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
        
        activeNewAribal = false;
        }
        }
        
        document.addEventListener('livewire:navigated',()=>{
        })
        newaribalSplid()
    </script>
    @endpush
    
</section>

