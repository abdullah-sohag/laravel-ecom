<?php

use Livewire\Component;
use App\Models\Category;
use App\Models\Product;
use App\Models\Sku;
use App\Models\Product_attribute_sku;
use App\Models\Product_Brand;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use Livewire\Attributes\Computed;

new class extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    public $search;
    public $sortPrice = '';
    public $category = '';
    public $targetListCategory;
    public $baseCategory;
    public $categorySet = [];
    public $selectCategory;

    public $max_price;
    public $min_price;

    public function maxVal(){
        return Sku::max('regular_price');
    }
    public function minVal(){
        return Sku::min('regular_price');
    }

    public function categoryArrange($array){
        
            
            foreach ($array as $value) {
                $a = Category::where('parent_id',$value)->get('id')->pluck('id');
                if (count($a)>0) {
                    $this->categorySet[] = $value;
                    $this->categoryArrange($a);                    
                } else {
                    $this->categorySet[] = $value;                    
                }
            
            }
    }

    public function check(){
        dd('ok');
    }

    public function targetCategory($base){
        $this->targetListCategory = Category::where('parent_id',$base)->get();
    }

    public function goNextCategory($id){
        $this->targetCategory($id);
        $this->categorySet = [];
        $this->categoryArrange([$id]);
        $this->selectCategory = $id;
    }

    public function goPreviousCategory($id){
        $this->targetCategory($id);
        $this->categoryArrange([$id]);
        $this->selectCategory = $id;
    }

    #[Computed]
    public function parentList(){
        $list = [];
        $key = true;
        $i=true;
        $stop = false;
        $p;
        while ($key && $this->selectCategory) {
        
            if ($i) {
                $q = Category::where('id',$this->selectCategory)->first();
                $list[] = $q;
                $p = $q->parent_id;
            if (!$p) {
                $stop = true;
            }
                $i = false;
            } else {
            
            $q = Category::where('id',$p)->first();
            $p = $q->parent_id;
            if (!$p) {
                $stop = true;
            }
                $list[] = $q;
            }
            
            
            if ($stop) {
                $key = false;
            }
        }       
        
        return array_reverse($list);
    }

    public $brand_id = [];
    public function brands(){
        return Product_Brand::all();
    }

    #[Computed]
    public function products(){
        
        return Product::where('isActive','1')
        ->whereIn('category_id',array_unique($this->categorySet))
        ->whereHas('product2sku',function($q){
            $q->where('quantity','>',2)
            ->whereBetween('regular_price',[$this->min_price,$this->max_price]);
        })
        ->when($this->brand_id,function($q){
            $q->whereIn('brand_id',$this->brand_id);
            $this->resetPage();
        })
        ->when($this->search,function($q){
            $q->where('name','like','%'.$this->search.'%');
            
        })
        ->when($this->sortPrice,function($q){
            $q->orderBy(
                Sku::select('regular_price')
                ->whereColumn('skus.product_id','products.id')
                ->take(1),
                $this->sortPrice
            );
            $this->resetPage();
        })
        ->paginate(8);
    }
    
    
    public function mount($slug){
        $this->category = $slug;
        $id = Category::where('slug',$slug)->first()?->id;
        $this->targetCategory($id);
        $this->baseCategory = $id;    
        $this->categoryArrange([$id]);

        $this->max_price = Sku::max('regular_price');
        $this->min_price = Sku::min('regular_price');
        
    }
};
?>

<main class="secondary-bg pb-5 pb-lg-0 default">
    @push('D_title') - {{$category}} @endpush

    <!-- page Head -->
    <section class="container-fluid text-center py-5 primary-color">
        <div class="kodchasan-regular h2 text-uppercase">{{$category}}</div>
        <div class="kodchasan-medium fs-18">Categorys / {{$category}}</div>
    </section>
    <!-- -/ page Head -->

    <div class="container">
        <div class="row">

            <!-- products -->
            <div class="col-md-9">
                <div class=" d-flex flex-wrap gap-2 justify-content-center">
            
                    @forelse ($this->products() as $item)
            
                    <livewire:utility.product_card wire:key='{{$item->id}}' :id="$item->id" :img="route('img',$item->img)"
                        :name="$item->name" product_link="{{route('product.details',$item->slug)}}" :sku="$item->product2sku"
                        :brand="$item->brand" />
                    @empty
                    <div>
                        here is no product abailable
                    </div>
                    @endforelse
            
                </div>
            
                <div class="pagination center-flex mt-2">
                    {{$this->products()->links()}}
                </div>
            
            
            </div>
            <!-- -/ products -->

            <div class="col-md-3">
                <div>

                    <div class=" py-2 mt-2">
                        <div>
                            <input type="search" wire:model.live.debounce.700ms='search' placeholder="Search by product name">
                        </div>
                    </div>

                    <div>
                        <div>
                            <span>Sorting by price</span>
                            <select wire:model.live='sortPrice'>
                                <option value="">Select</option>
                                <option value="DESC">High to Low</option>
                                <option value="ASC">Low to High</option>
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <div class="filter_items filters_items_hide d-flex flex-column gap-2">
                            <div class="range-slider">
                                <div class="range-fill"></div>
                        
                                <input type="range" wire:model.live='min_price' class="min-price" min="{{$this->minVal()}}"
                                    max="{{$this->maxVal()}}" step="1" />
                        
                                <input type="range" wire:model.live='max_price' class="max-price" min="{{$this->minVal()}}"
                                    max="{{$this->maxVal()}}" step="1" />
                            </div>
                        
                            <div class=" d-flex px-1 gap-2">
                                <div class=" w-50">
                                    <span>Min Price</span>
                                    <input wire:model.live='min_price' class=" w-100" type="number">
                                </div>
                                <div class=" w-50">
                                    <span>Max Price</span>
                                    <input wire:model.live='max_price' class=" text-end w-100" type="number">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class=" p-1 mt-2">

                        <div class=" p-1 m-1 d-flex gap-1">
                            @foreach ($this->parentList() as $item)
                                <button class=" h-mx-contant" wire:click="goPreviousCategory({{$item->id}})">{{$item->name}}</button>
                            @endforeach
                        </div>
                        <hr>
                        <div class=" d-flex flex-column gap-2 justify-content-center">
                            @foreach ($targetListCategory as $item)
                                <button class=" w-lg-mx-contant" wire:click="goNextCategory({{$item->id}})">{{$item->name}}</button>
                            @endforeach
                        </div>

                    </div>

                    <div class=" p-2 my-2">
                        <div class="filter_content secondary-bg primary-color shadow">
                            <div class="filter_head d-flex justify-content-between align-items-center border-1 border-bottom border-info">
                                <span class="kodchasan-bold h4">Brand</span>
                                <button onclick="showItem(this)" class="btn primary-color fs-18 fw-bold d-md-none">
                                    <span>+</span>
                                    <span class="d-hide">-</span>
                                </button>
                            </div>
                            <div class="filter_items filters_items_hide d-flex flex-column gap-2">
                        
                                @foreach ($this->brands() as $item)
                                <div wire:key='{{$item->id}}' class="d-flex gap-2 kodchasan-semibold">
                                    <input wire:model.live="brand_id" type="checkbox" name="category" value="{{$item->id}}" />
                                    <label for="snakers" class="fs-16 text-capitalize"> {{$item->brand}} </label>
                                </div>
                                @endforeach
                        
                        
                            </div>
                        </div>
                    </div>

                    <div class="mt-2">
                        <p class="pb-2 m-0 h5 kodchasan-medium position-relative category-head">Postes</p>
                    
                        <div class="related-posts mt-1">
                    
                            <a href="#" class="d-flex a-link gap-3 my-1">
                    
                                <div class="r-post-img">
                                    <img src="https://preview.colorlib.com/theme/ashion/img/blog/sidebar/fp-2.jpg" alt="" class=" img-full">
                                </div>
                    
                                <div class="r-post-content">
                                    <p class=" m-0 p-0 kodchasan-medium primary-color fs-15">Amf Cannes Red Carpet Celebrities Kend...</p>
                                    <span class=" kodchasan-light text-black-50 fs-14">seb 17, 2029</span>
                                </div>
                            </a>
                    
                            <a href="#" class=" d-flex a-link gap-3 my-1">
                    
                                <div class="r-post-img">
                                    <img src="https://preview.colorlib.com/theme/ashion/img/blog/sidebar/fp-2.jpg" alt="" class=" img-full">
                                </div>
                    
                                <div class="r-post-content">
                                    <p class=" m-0 p-0 kodchasan-medium primary-color fs-15">Amf Cannes Red Carpet Celebrities Kend...</p>
                                    <span class=" kodchasan-light text-black-50 fs-14">seb 17, 2029</span>
                                </div>
                            </a>
                    
                            <a href="#" class=" d-flex a-link gap-3">
                    
                                <div class="r-post-img">
                                    <img src="https://preview.colorlib.com/theme/ashion/img/blog/sidebar/fp-2.jpg" alt="" class=" img-full">
                                </div>
                    
                                <div class="r-post-content">
                                    <p class=" m-0 p-0 kodchasan-medium primary-color fs-15">Amf Cannes Red Carpet Celebrities Kend...</p>
                                    <span class=" kodchasan-light text-black-50 fs-14">seb 17, 2029</span>
                                </div>
                            </a>
                    
                        </div>
                    </div>
                    

                </div>
            </div>
        </div>
        <button wire:click='check'>check</button>

        <livewire:utility.best_seller />

        <livewire:utility.single_product_cart :id="5" />
    </div>
    
</main>

<style>
    .r-post-img{
    width: 110px;
    height: 73px;
    }
</style>