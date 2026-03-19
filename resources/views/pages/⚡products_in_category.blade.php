<?php

use Livewire\Component;
use App\Models\Category;
use App\Models\Product;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    public $category = '';
    public $categorySet = [];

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

    public function products(){
        return Product::where('isActive','1')
        ->whereIn('category_id',array_unique($this->categorySet))->paginate(8);
    }
    
    
    public function mount($slug){
        $this->category = $slug;
        $id = Category::where('slug',$slug)->first()?->id;        
        $this->categoryArrange([$id]);
        
    }
};
?>

<main>

    <!-- page Head -->
    <section class="container-fluid text-center py-5 primary-color">
        <div class="kodchasan-regular h2 text-uppercase">{{$this->category}}</div>
        <div class="kodchasan-medium fs-18">Categorys / {{$this->category}}</div>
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
    </div>
    
</main>

<style>
    .r-post-img{
    width: 110px;
    height: 73px;
    }
</style>