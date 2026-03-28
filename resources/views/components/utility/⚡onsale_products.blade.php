<?php

use Livewire\Component;
use App\Models\on_sale;
use Carbon\Carbon;
use Livewire\Attributes\On;
use App\Models\Product;

new class extends Component
{
    public $is_on_sale_date, $on_sale_date, $is_on_sale_status;

    public function call_onsale_p_slid(){
        $splidCount = count($this->onsale_products());
        $this->dispatch(
            "onSale.splid",
            perPage: $splidCount>2 ? 3:$splidCount,
            perPageM: $splidCount>1 ? 2:$splidCount,
            perPageS: $splidCount>0 ? 1:$splidCount,
        );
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

    public function mount(){

        $on_sale = on_sale::first();
        $this->on_sale_date = $on_sale?->sale_date;
        $this->is_on_sale_date = (strtotime($on_sale?->sale_date) > strtotime(Carbon::now()));
        $this->is_on_sale_status = $on_sale?->status;
    }
};
?>

<section>
    @if ($this->is_on_sale_date && $this->is_on_sale_status)
    <div x-init="$wire.call_onsale_p_slid()" class="primary-color py-3">
        <div class="container">
    
            <div class=" py-1">
                <div class="h1">On Sale Products</div>
            </div>
    
            <div id="onTimer" time="{{Carbon::parse($this->on_sale_date)->toIso8601String()}}"
                class=" my-3 p-1 center-flex">
    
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
    
            <div>
                <div id="onSale" class="new_product_slid splide" aria-label="Splide Basic HTML Example">
                    <div class="splide__track">
                        <ul class="splide__list">
    
                            @forelse ($this->onsale_products() as $item)
                            <li wire:key="{{$item->id}}" class="splide__slide center-flex">
                                <livewire:utility.product_card :id="$item->id" :img="route('img',$item->img)"
                                    :name="$item->name" product_link="{{route('product.details',$item->slug)}}"
                                    :sku="$item->product2sku" :brand="$item->brand" />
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
    
    </div>
    @endif
</section>