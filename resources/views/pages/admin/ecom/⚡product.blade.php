<?php
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Computed;
use App\Models\Category;
use App\Models\Product_Brand;
use Livewire\Component;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Url;

new
#[Layout('layouts::admin')]
class extends Component
{
    use WithFileUploads;
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';
    public $popUp = false;

    public $update = false;
    public $updateId = '';
    public $updateImg = '';

    // category
    public $set_category_id = null;
    public function changeParent($id){
        $this->set_category_id = $id;
    }
    
    public $backBtn = false;
    
    #[Computed]
    public function category_lists(){
        
        $list = [];
        $key = true;
        $i=true;
        $stop = false;
        $p;
        while ($key && $this->set_category_id) {
            
            if ($i) {
                $q = Category::where('id',$this->set_category_id)->first();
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

        if (count($list)>0) {
            $this->backBtn = true;
        }else {
            $this->backBtn = false;
        }

        return array_reverse($list);
    }
    #[Computed]
    public function set_categories(){
        return Category::where('parent_id',$this->set_category_id)->get();
    }

    // -/ category


    #[Rule('required')]
    public $name = '';
    
    public $brand_id = 0;
    #[Rule('required')]
    public $isActive;
    #[Rule('required')]
    public $short_description = '';
    #[Rule('required')]
    public $description = '';
    #[Rule('image|max:1024')]
    public $img = '';
    #[Rule('required')]
    public $category_id = '';

    public function refresh(){
        $this->name = '';
        $this->brand_id = 0;
        $this->isActive = 1;
        $this->short_description = '';
        $this->description = '';
        $this->img = '';
        $this->category_id = '';
        $this->updateImg = '';
        $this->set_category_id = null;
        $this->popUp = false;
        $this->updateId = '';
        $this->update = false;
    }

 

    public function add(){
        $this->category_id = $this->set_category_id;
        $this->validate();

        $product = new Product();
        $product->name = $this->name;
        $product->brand_id = $this->brand_id;
        $product->isActive = $this->isActive;
        $product->short_description = $this->short_description;
        $product->description = $this->description;
        $product->category_id = $this->category_id;
        if ($this->img) {
            $imgName = 'product-'.time().'-'.$this->img->getClientOriginalName();
            $imgPath = $this->img->storeAs('images',$imgName);
            $product->img = $imgName;
        }
        $product->save();
        $this->refresh(); 
        $this->dispatch("quill.load", content: '');
        $this->js("alert('Product is uploaded')");
    }

    
    
    public function edit($id){
        $this->updateId = $id;
        $product = Product::where('id',$id)->first();
        $this->name = $product->name;
        $this->brand_id = $product->brand_id;
        $this->short_description = $product->short_description;
        $this->description = $product->description;
        $this->updateImg = $product->img;
        $this->category_id = $product->category->id;
        $this->set_category_id = $product->category->id;
        $this->popUp = true;
        $this->update = true;

        $this->dispatch("quill.load",  content: $this->description);
    }

    public function updateData(){
        $this->validate();

        $product = Product::where('id',$this->updateId)->first();
        $product->name = $this->name;
        $product->brand_id = $this->brand_id;
        $product->isActive = $this->isActive;
        $product->short_description = $this->short_description;
        $product->description = $this->description;
        $product->category_id = $this->set_category_id;

        if ($this->img) {
            if ($product->img && Storage::exists("/images/".$product->img)) {
                unlink(base_path("storage/app/private/images/".$product->img));
            }
            $imgNameU = 'product-'.time().'-'.$this->img->getClientOriginalName();
            $imgPath = $this->img->storeAs('images',$imgNameU);
            $product->img = $imgNameU;
        }
        $product->update();

        $this->refresh();
        $this->dispatch("quill.load", content: '');
        $this->js("alert('Product is update success')");
        
    }

    public function delete($id){
        if ($product = Product::where('id',$id)->first()) {
            if ($product->img && Storage::exists("/images/".$product->img)) {
                unlink(base_path("storage/app/private/images/".$product->img));
            }
            $product->delete();
            $this->js("alert('Product is Delete success')");
        }
    }

    public function is_active($id,$bol){
        $product = Product::where('id',$id)->first();
        if ($bol) {
            $product->isActive = 0;
        } else {
            $product->isActive = 1;
        }
        
        $product->update();
        
    }

    #[Computed]
    public function productList(){
        return Product::with("category")->with('brand')->paginate(6);
        
    }

    public function brandtList(){
        return Product_Brand::get();
    }


    #[Url(history: true)]
    public $search = '';
    
    
    #[Computed]
    public function result_result(){
        if (strlen($this->search) > 2) {
            return Product::where('name','like','%'.$this->search.'%')->paginate(6);
        
        }else {
            return [];
        }
    }

   
    

};
?>


<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Product' />
    <!-- -/page title -->


<div>
    
</div>

    <!-- contents -->
    <div class="row g-2 p-2">
 
        <div class=" position-relative h-100">
            <!-- Popups -->
            <div wire:show='popUp' class="popup position-absolute w-100 popup secondary-bg center-flex shadow-lg p-2">
                <div class="w-75">
                    <button wire:click="popUp = false; refresh()" class="btn btn-primary mx-auto d-block">Close</button>

                    <form
                        @if ($update)
                        wire:submit.prevent='updateData'
                        @else                            
                        wire:submit.prevent='add'
                        @endif
                      class=" flex-column d-flex gap-2 secondary-bg primary-color" enctype="multipart/form-data">

                        <div class="form-group">
                            <p>Category</p>

                            <div>
                                @foreach ($this->set_categories as $item)
                                <span wire:key='{{$loop->index}}' wire:click="changeParent({{$item->id}})"
                                    class="btn border border-1 border-info primary-color"> {{$item->name}} </span>
                                @endforeach
                            </div>

                            <div class="set_selected_category">
                                select category
                                <span wire:show="backBtn" wire:click="changeParent({{'null'}})"
                                    class="btn border border-1 border-info primary-color">
                                    Reset </span>

                                @foreach ($this->category_lists as $item)
                                <span wire:click="changeParent({{$item->id}})" wire:key='{{$loop->index}}'
                                    class="btn border border-1 border-primary primary-color"> {{$item->name}} </span>
                                @endforeach

                            </div>


                            @error('category_id')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror

                        </div>

                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Product Name</label>
                            <input type="text" class="form-control" wire:model.live.blur='name'
                                placeholder="Product Name">
                            @error('name')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Select Brand</label>
                            <select class="form-control" wire:model.live='brand_id'>
                                <option>Select Brand</option>
                                @foreach ($this->brandtList() as $item)
                                <option value="{{$item->id}}" wire:key='{{$loop->index}}'> {{$item->brand}} </option>
                                @endforeach
                        
                            </select>
                        
                            @error('brand_id')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">isActive</label>
                            <select class="form-control" wire:model.live='isActive'>
                                <option value="">Select</option>
                                <option value="1">Enable</option>
                                <option value="0">Disable</option>                                
                            </select>
                        
                            @error('isActive')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Short Discription</label>
                            <textarea class="form-control" wire:model.live.blur='short_description' cols="30"
                                rows="3"></textarea>
                            @error('short_description')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>
                        
                        @island
                        <div onload="getToolbar()"
                            wire:ignore
                            x-data="{
                                description: @entangle('description'),
                                endpoint: null
                            }"
                            x-init="
                                endpoint = new Quill($refs.quillEditor,{
                                    theme:'snow'
                                });
                                endpoint.root.innerHTML = description;
                                endpoint.on('text-change', function(){
                                   description = endpoint.root.innerHTML; 
                                });
                                
                            "
                         class="form-group">
                            <label class=" kodchasan-regular fs-18">Discription</label>
                            <div id="quilContent" x-ref="quillEditor">{!! $description !!}</div>    

                              
                            @error('description')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div> 
                        @endisland                     

                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Product Image</label>
                            <div class="row">
                                <div class=" col-7">
                                    <input type="file" wire:model.live.blur='img' class="form-control"
                                        placeholder="Select Image" accept=".jpg,.png,.jpeg">
                                </div>
                                
                                <div class=" col-5">
                                    @if ($img)
                                        @php
                                            $canPreview = in_array($img->guessExtension(),['png','jpg','jpeg'])
                                        @endphp
                                        @if ($canPreview)
                                            <img class="up_img" src="{{$img->temporaryUrl()}}">
                                        @endif
                                    
                                    @else
                                    <img class="up_img" src="{{route('img',$updateImg)}}">
                                    @endif
                                </div>

                                

                            </div>

                            @error('img')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>



                        <div class="form-group">
                            <button type="submit" class="btn btn-primary form-control"> <span>Submit</span> <span
                                    wire:loading>....</span></button>
                        </div>

                    </form>
                    
                </div>
            </div>
            <!-- Popups -->

            <!-- add button -->
            <div class=" d-flex justify-content-between align-items-center">
                <div class=" kodchasan-regular primary-color d-flex gap-2 align-items-center">
                    <span>Add Product</span> <button wire:click="popUp = true" type="button" class="btn btn-primary"> Add
                    </button>
                </div>

                <div class=" search_input_box d-flex flex-row">
                    <input type="search" wire:model.live="search" placeholder="search" class="w-100 p-2 fs-16 kodchasan-regular">
                    
                </div>

            </div>
            <!-- -/add button -->

            <!-- product lists -->
            <table class="table table-striped primary-color">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Product Name</th>
                        <th scope="col">short_description</th>
                        <th scope="col">description</th>
                        <th scope="col">img</th>
                        <th scope="col">Category</th>
                        <th scope="col">Brand</th>
                        <th scope="col">active</th>
                        <th scope="col">action</th>
                    </tr>
                </thead>

                @if (strlen($this->search) > 2)

                <div wire:loading>
                    Searching...
                </div>

                    <tbody>
                    
                        @foreach ($this->result_result() as $item)
                            <tr wire:key='{{$item->id}}'>
                                <th scope="row">{{$loop->index + 1}}</th>
                                <td><a target="new" href="{{route('product.single',$item->id)}}" class="primary-color un-link"> {{$item->name}}
                                    </a></td>
                                <td class=" primary-color"> {{$item->short_description}} </td>
                                <td class=" primary-color"> {!! $item->description !!} </td>
                                <td class=" primary-color">
                                    <div class="list_product_img">
                                        @if ($item->img)
                                        <img class=" img-full" src="{{route('img',$item->img)}}" alt="">
                                        @endif
                                    </div>
                        
                                </td>
                                <td class=" primary-color">
                                    {{$item->category->name}}
                                </td>
                                <td class=" primary-color">
                                    @if ($item->brand)
                                    <span>{{$item->brand->brand}}</span>
                                    @else
                                    <span>No brand</span>
                                    @endif
                                </td>

                                <td>
                                    <button wire:click="is_active({{$item->id}},{{$item->isActive}})">
                                        @if ($item->isActive)
                                        <span>Enable</span>
                                        @else
                                        <span>Disable</span>
                                        @endif
                                    </button>
                                </td>
                        
                                <td>
                                    <button wire:click="edit('{{$item->id}}')"
                                        class="btn primary-color border border-1 border-info">Edit</button>
                                    <button wire:click="delete('{{$item->id}}')" wire:confirm='Are you sure you want to delete this Product?'
                                        class="btn primary-color border border-1 border-danger">Delate</button>
                                </td>
                        
                            </tr>
                        @endforeach
                    
                    
                    </tbody>
                @else
                    
                    <tbody>

                        @foreach ($this->productList() as $item)
                            <tr wire:key='{{$item->id}}'>
                                <th scope="row">{{$loop->index + 1}}</th>
                                <td><a target="new" href="{{route('product.single',$item->id)}}" class="primary-color un-link"> {{$item->name}} </a></td>
                                <td class=" primary-color"> {{$item->short_description}} </td>
                                <td class=" primary-color"> {!! $item->description !!} </td>
                                <td class=" primary-color">
                                    <div class="list_product_img">
                                        @if ($item->img)
                                            <img class=" img-full" src="{{route('img',$item->img)}}" alt="">
                                        @endif
                                    </div>
                                        
                                </td>
                                <td class=" primary-color">
                                    {{$item->category->name}}
                                </td>
                                <td class=" primary-color">
                                    @if ($item->brand)
                                    <span>{{$item->brand->brand}}</span>
                                    @else
                                        <span>No brand</span>
                                    @endif
                                </td>

                                <td>
                                    <button wire:click="is_active({{$item->id}},{{$item->isActive}})">
                                        @if ($item->isActive)
                                            <span>Enable</span>
                                        @else
                                            <span>Disable</span>
                                        @endif
                                    </button>
                                </td>

                                <td>
                                    <button wire:click="edit('{{$item->id}}')" class="btn primary-color border border-1 border-info">Edit</button>
                                    <button wire:click="delete('{{$item->id}}')" wire:confirm='Are you sure you want to delete this Product?' class="btn primary-color border border-1 border-danger">Delate</button>
                                </td>

                            </tr>
                        @endforeach


                    </tbody>

                    <tfoot>
                        <tr>
                            <td colspan="7" class=" text-center">
                                <div class="pagination">
                                    {{$this->productList()->links()}}
                                </div>
                            </td>
                        </tr>
                    </tfoot>
                @endif

            </table>

            
            <!-- -/product lists -->


        </div>

    </div>
    <!-- -/ contents -->

</section>

<script>
    document.addEventListener('quill.load',e=>{
        let quilContent = document.querySelector('#quilContent .ql-editor');
        quilContent.innerHTML = e.detail.content        
    })

    let toolbars = document.querySelector('.ql-toolbar');
    console.log(toolbars)
    function getToolbar(){
        console.log('ok')
    }
</script>

<style>
    .popup{
        z-index: 4;
    }
</style>

