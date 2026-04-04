<?php

use Livewire\Component;
use App\Models\Category;
use App\Models\Product;
use App\Models\Product_attribute_sku;
use App\Models\Product_Brand;
use App\Models\Sku;
use Livewire\WithPagination;
use Soap\ShoppingCart\Facades\ShoppingCart;
use Livewire\WithoutUrlPagination;
use App\Models\classproduct;

new class extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    public $sizeList = [];
    
    public function sizes(){
        return Product_attribute_sku::whereHas('product_attribute',function($q){
            $q->where('name','size');
        })->distinct()->pluck('value');
    }

    public $colorList = [];
    public function colors(){
        return Product_attribute_sku::whereHas('product_attribute',function($q){
            $q->where('name','color');
        })->distinct()->pluck('value');
    }

    public $class = [];
    public function classList(){
        return classproduct::all();
    }

    public $brand_id = [];
    public function brands(){
        return Product_Brand::all();
    }

    public $search;
    public $sortPrice = '';
    public $max_price;
    public $min_price;
    

    public function maxVal(){
        return Sku::max('regular_price');
    }
    public function minVal(){
        return Sku::min('regular_price');
    }
    
    public function mount(){
        $this->max_price = Sku::max('regular_price');
        $this->min_price = Sku::min('regular_price');
    }
    
    public $parent_id = null;
    public $parentArray = [];
    public $categorySet = [];

    public function categories(){
        return Category::where('parent_id',$this->parent_id)->get();
    }

    
    public function callCategoryChild($id){
        $this->parent_id = $id;
        $this->parentArray[] = $id;
        
        $this->categorySet = [];
        $this->categoryArrange([$this->parentArray[(count($this->parentArray)-1)]]);
    }

    public function asinParent($id = null){
        
        
        if ($id) {
            $i = array_search($id,$this->parentArray);
            $c = count($this->parentArray);
            if ($i == ($c-2)) {
                unset($this->parentArray[$i+1]);
            }else{
                array_splice($this->parentArray,($i+1),($c-$i));
            }
        $this->categoryArrange([$this->parentArray[(count($this->parentArray)-1)]]);
        
        }else{
            $this->parentArray = [];
        }
        
        $this->parent_id = $id;
    
    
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
    

    

    #[Computed]
    public function callParent(){
        $menu = [];
        
        
        if ($this->parent_id) {
            foreach ($this->parentArray as $val) {
                $category = Category::where('id',$val)->first();
                $menu[] = $category;
            
            }
        
        }
        
        return $menu;
    }

    #[Computed()]
    public function products(){
        
        return Product::where('isActive','1')
        ->when($this->search,function($q){
            $q->where('name','like','%'.$this->search.'%')
              ->orWhereHas('product2sku',function($r){
                $r->where('SKU','like','%'.$this->search.'%');
              });
        
        })
        ->when($this->class,function($q){
            $q->whereHas('productClass',function($p){
                $p->whereIn('classproduct_id',$this->class);
                $this->resetPage();
            });
        })
        ->when($this->brand_id,function($q){
            $q->whereIn('brand_id',$this->brand_id);
            $this->resetPage();
        })
        ->when($this->parentArray,function($q){
            $q->whereIn('category_id',array_unique($this->categorySet));
            $this->resetPage();
        })
        ->whereHas('product2sku',function($q){
            $q->where('quantity','>',0)
            ->whereBetween('regular_price',[$this->min_price,$this->max_price]);            
        })
        ->when($this->sizeList,function($q){
            $q->whereHas('product2attribute2sku',function($p){
                $p->whereIn('value',$this->sizeList);
                $this->resetPage();
            });
        })
        ->when($this->colorList,function($q){
            $q->whereHas('product2attribute2sku',function($p){
                $p->whereIn('value',$this->colorList);
                $this->resetPage();
            });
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
        ->with('product2sku')          
        ->paginate(8);
    }


};
?>

<main class="secondary-bg pb-5 pb-lg-0 default">

    
    <!-- page Head -->
    <section class="container-fluid text-center py-5 primary-color">
        <div class="kodchasan-regular h2">All Brands</div>
        <div class="kodchasan-medium fs-18">Home / All brands</div>
    </section>
    <!-- -/ page Head -->
   
    <!-- shop -->
    <section>



        <div class="container">
            <div class="row">
                <!-- shop sideer -->
                <div class="col-md-3">
                    <div class="d-flex flex-column gap-2">

                        {{-- search --}}
                        <div class=" py-2 mt-2">
                            <div>
                                <input type="search" wire:model.live.debounce.700ms='search' placeholder="Search by product name">
                            </div>
                        </div>
                        {{-- search --}}

                        <!-- price range -->
                        <div class="filter_content secondary-bg primary-color shadow">
                            <div
                                class="filter_head d-flex justify-content-between align-items-center border-1 border-bottom border-info">
                                <span class="kodchasan-bold h4">Price range</span>
                                <button onclick="showItem(this)" class="btn primary-color fs-18 fw-bold d-md-none">
                                    <span>+</span>
                                    <span class="d-hide">-</span>
                                </button>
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

                            <div class="filter_items filters_items_hide d-flex flex-column gap-2">
                                <div class="range-slider">
                                    <div class="range-fill"></div>

                                    <input type="range" wire:model.live='min_price' class="min-price"  min="{{$this->minVal()}}" max="{{$this->maxVal()}}" step="1" />

                                    <input type="range" wire:model.live='max_price' class="max-price"  min="{{$this->minVal()}}" max="{{$this->maxVal()}}" step="1" />
                                </div>

                                <div class=" d-flex px-1 gap-2">
                                    <div class=" w-50">
                                        <span>Min Price</span>
                                        <input wire:model.live='min_price' class=" w-100" type="number" >
                                    </div>
                                    <div class=" w-50">
                                        <span>Max Price</span>
                                        <input wire:model.live='max_price' class=" text-end w-100" type="number" >
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- -/ price range -->

                        

                        <!-- Brand -->
                        <div class="filter_content secondary-bg primary-color shadow p-2">
                            <div
                                class="filter_head d-flex justify-content-between align-items-center border-1 border-bottom border-info">
                                <span class="kodchasan-bold h4">Brand</span>
                                <button onclick="showItem(this)" class="btn primary-color fs-18 fw-bold d-md-none">
                                    <span>+</span>
                                    <span class="d-hide">-</span>
                                </button>
                            </div>
                            <div class="filter_items filters_items_hide d-flex flex-column gap-2">

                                @foreach ($this->brands() as $item)
                                <div wire:key='{{$item->id}}' class="d-flex gap-2 kodchasan-semibold">
                                    <input wire:model.live="brand_id" type="checkbox" name="category"
                                        value="{{$item->id}}" />
                                    <label for="snakers" class="fs-16 text-capitalize"> {{$item->brand}} </label>
                                </div>
                                @endforeach


                            </div>
                        </div>
                        <!-- -/ Brand -->
                        
                        {{-- {{implode(',',$this->callParent())}} --}}
                        <!-- category -->
                        <div class="filter_content secondary-bg primary-color shadow p-2">
                            <div
                                class="filter_head d-flex justify-content-between align-items-center border-1 border-bottom border-info">
                                <span class="kodchasan-bold h4">Category</span>
                                <button onclick="showItem(this)" class="btn primary-color fs-18 fw-bold d-md-none">
                                    <span>+</span>
                                    <span class="d-hide">-</span>
                                </button>
                            </div>

                            <div class="filter_items filters_items_hide d-flex flex-column gap-2">
                                <div>
                                    <div wire:show="parent_id" class=" d-flex mb-2">
                                        <div class=" kodchasan-regular primary-color d-flex gap-2 align-items-center flex-wrap">
                                            
                                            @foreach ($this->callParent() as $k=>$v)
                                                <button wire:key='{{$v->id}}' wire:click="asinParent({{$v->parent_id}})" type="button" class="btn btn-info fs-14">
                                                     <
                                                    {{$v->name}}

                                                </button>                                    
                                            @endforeach

                                        </div>
                                        <hr><br>
                                    </div>
                                    <div class=" d-flex flex-column gap-1 justify-content-center align-items-center">
                                        @foreach ($this->categories() as $item)
                                        
                                            <button wire:key='{{$item->id}}' wire:click="callCategoryChild({{$item->id}})" for="snakers" class="fs-16 text-capitalize btn btn-primary"> {{$item->name}} </button>
                                      
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- -/ category -->
                        
                        <!-- ClassList -->
                        <div class="filter_content secondary-bg primary-color shadow p-2">
                            <div class="filter_head d-flex justify-content-between align-items-center border-1 border-bottom border-info">
                                <span class="kodchasan-bold h4">Class</span>
                                <button onclick="showItem(this)" class="btn primary-color fs-18 fw-bold d-md-none">
                                    <span>+</span>
                                    <span class="d-hide">-</span>
                                </button>
                            </div>
                            <div class="filter_items filters_items_hide d-flex flex-column gap-2">
                        
                                @foreach ($this->classList() as $item)
                                <div wire:key='{{$item->id}}' class="d-flex gap-2 kodchasan-semibold">
                                    <input wire:model.live="class" type="checkbox" name="class" value="{{$item->id}}" />
                                    <label for="snakers" class="fs-16 text-capitalize"> {{$item->name}} </label>
                                </div>
                                @endforeach
                        
                        
                            </div>
                        </div>
                        <!-- -/ ClassList -->

                        <!-- size -->
                        <div class="filter_content secondary-bg primary-color shadow p-2">
                            <div
                                class="filter_head d-flex justify-content-between align-items-center border-1 border-bottom border-info">
                                <span class="kodchasan-bold h4">Size</span>
                                <button onclick="showItem(this)" class="btn primary-color fs-18 fw-bold d-md-none">
                                    <span>+</span>
                                    <span class="d-hide">-</span>
                                </button>
                            </div>
                            <div class="filter_items filters_items_hide d-flex flex-row flex-wrap gap-3">
                                @foreach ($this->sizes() as $item)
                                    
                                <div class="d-flex gap-2 kodchasan-semibold">
                                    <input type="checkbox" wire:model.live='sizeList' value="{{$item}}" >
                                    <label for="all" class="fs-16 text-capitalize"> {{$item}} </label>
                                </div>
                                @endforeach

                                
                            </div>
                        </div>
                        <!-- -/ size -->

                        <!-- color -->
                        <div class="filter_content secondary-bg primary-color shadow p-2">
                            <div
                                class="filter_head d-flex justify-content-between align-items-center border-1 border-bottom border-info">
                                <span class="kodchasan-bold h4">Color</span>
                                <button onclick="showItem(this)" class="btn primary-color fs-18 fw-bold d-md-none">
                                    <span>+</span>
                                    <span class="d-hide">-</span>
                                </button>
                            </div>
                            <div class="filter_items filters_items_hide d-flex flex-row flex-wrap gap-3">
                                @foreach ($this->colors() as $item)
                                    
                                <div class="d-flex gap-2 kodchasan-semibold">
                                    <input type="checkbox" wire:model.live='colorList' value="{{$item}}" >
                                    <label style="background-color: {{$item}}; width: 15px; height: 15px;" class="fs-16 text-capitalize"> </label>
                                </div>
                                @endforeach

                                
                            </div>
                        </div>
                        <!-- -/ color -->

                    </div>
                </div>


                <!-- -/ shop sideer -->

                <!-- shop main -->
                <div class="col-md-9">
                    <div class=" d-flex flex-wrap gap-2">
                        
                        @forelse ($this->products() as $item)                       
                            
                            {{-- <livewire:utility.product_card
                            wire:key='{{$item->id}}'
                            :id="$item->id" 
                            :img="route('img',$item->img)"
                            :name="$item->name" 
                            product_link="{{route('product.details',$item->slug)}}"                            
                            :sku="$item->product2sku" 
                            :brand="$item->brand" /> --}}

                            <livewire:utility.single_product_cart wire:key='{{$item->id}}' :item="$item" />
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
                <!-- -/ shop main -->
            </div>
        </div>
    </section>
    <!-- -/ shop -->

</main>
