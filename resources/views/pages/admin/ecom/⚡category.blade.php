<?php
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;
use App\Models\Category;
use Livewire\WithFileUploads;
use Livewire\Attributes\Url;


new
#[Layout('layouts::admin')]
 class extends Component
{
    use WithFileUploads;

    public $modal =false;
    public $update = null;
    public $up_img = '';
    public $parent_id = null;
    public $parentArray = [];
   
    #[Rule('required')]
    public $name = '';
    #[Rule('image|max:1024')]
    public $image = '';

    public function is_add(){
        $this->modal = true;
        $this->name= '';
        $this->image= '';
        $this->up_img= '';
    }

    public function add(){
        
        $this->validate();
        if ($this->update) {
            $this->update->name = $this->name;

            if ($this->image) {
                if ($this->update->image && Storage::exists("/images/".$this->update->image)) {
                    unlink(base_path("storage/app/private/images/".$this->update->image));
                }
                $imgNameU = 'Category-'.time().'-'.$this->image->getClientOriginalName();
                $imgPath = $this->image->storeAs('images',$imgNameU);
                $this->update->image = $imgNameU;
            }

            $this->update->update();
            $this->update = null;
            $this->js("alert('Category Update success')");
        } else {
            if ($this->parent_id) {

                if ($this->image) {
                    $imgName = 'Category-'.time().'-'.$this->image->getClientOriginalName();
                    $imgPath = $this->image->storeAs('images',$imgName);

                    Category::create(['name'=>$this->name,'parent_id'=> intval($this->parent_id),'image'=>$imgName]);
                } else {
                    Category::create(['name'=>$this->name,'parent_id'=> intval($this->parent_id)]);
                }
                                
            } else {
                if ($this->image) {
                    $imgName = 'Category-'.time().'-'.$this->image->getClientOriginalName();
                    $imgPath = $this->image->storeAs('images',$imgName);

                    Category::create(['name'=>$this->name,'image'=>$imgName]);
                } else {
                    Category::create($this->only(['name']));
                }
                
            }
            
            $this->js("alert('Category Add success')");        
            }
        
        $this->name = '';
        $this->modal =false;
    }

    public function category_del($id){
        
        if ($item_category = Category::where('id',$id)->first()) {
            if ($item_category->image && Storage::exists("/images/".$item_category->image)) {
                unlink(base_path("storage/app/private/images/".$item_category->image));
            }
            $item_category->delete();
        }
    
    }
    
    public function category_update($id){
        $this->modal =true;
        $this->update = Category::where('id',$id)->first();
        $this->name = $this->update->name;
        $this->up_img = $this->update->image;
        $this->image= '';
        
    }

    public function callChild($id){
        $this->parent_id = $id['id'];
        $this->parentArray[] = $id['id'];

        $this->search = '';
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
            
              
        }else{
            $this->parentArray = [];
        }
        
        $this->parent_id = $id;
        
        
        
    }

    #[Url(history: true)]
    public $search = '';

    public function searchReset(){
        $this->search = '';
    }
    #[Computed]
    public function result_result(){
        if (strlen($this->search) > 2) {
            return Category::where('name','like','%'.$this->search.'%')->get();
        
        }else {
            return [];
        }
    }
    
    #[Computed]
    public function categories(){
        return Category::where('parent_id',$this->parent_id)->get();
    }

    #[Computed]
    public function callParent(){
        $menu = [];
        if ($this->parent_id) {
            foreach ($this->parentArray as $key=>$val) {
                $menu[$key] = Category::where('id',$val)->first();
            }
            
        }
            // dd($menu);    
     return $menu;
    }

    
};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Category' />
    <!-- -/page title -->

    <!-- contents -->
    <div class="row g-2 p-2">

        <div class=" position-relative h-100">
            {{-- pop up --}}
            <div wire:show="modal" class=" position-absolute w-100 popup secondary-bg center-flex shadow-lg p-2">

                <div class="w-75">
                    <button wire:click="modal = false; name= '' " class="btn btn-primary mx-auto d-block">Close</button>

                    <form wire:submit.prevent="add" class=" flex-column d-flex gap-2">
                        
                        <div class="form-group">
                            <label for="formGroupExampleInput" class=" kodchasan-regular fs-18">Category Name</label>
                            <input type="text" wire:model.live.debounce.150ms='name' class="form-control"
                                id="formGroupExampleInput" placeholder="Category Name">
                            @error('name')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="formGroupExampleInput" class=" kodchasan-regular fs-18">Category Image</label>
                            <input type="file" wire:model.live='image' class="form-control" 
                                placeholder="Category Image" accept=".jpg,.png,.jpeg">
                            @error('image')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror

                            <div>
                                @if ($image)
                                    @php
                                        $canPreview = in_array($image->guessExtension(),['png','jpg','jpeg'])
                                    @endphp
                                    @if ($canPreview)
                                        <img class="up_img" src="{{$image->temporaryUrl()}}">
                                    @endif
                                
                                @else
                                <img class="up_img" src="{{route('img',$up_img)}}">
                                @endif
                            </div>

                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary form-control"> <span>Submit</span> <span
                                    wire:loading>....</span></button>
                        </div>

                    </form>
                </div>

            </div>
            {{-- -/ pop up --}}

            <div wire:show="parent_id">
                <div class=" kodchasan-regular primary-color d-flex gap-2 align-items-center">
                    @foreach ($this->callParent() as $k=>$v)
                    <button wire:click="asinParent({{$v->parent_id }})" type="button" class="btn btn-primary"> {{$v->name}} </button>
                        
                    @endforeach
                </div>
            </div>

            <div class=" d-flex justify-content-between align-items-center">
                <div class=" kodchasan-regular primary-color d-flex gap-2 align-items-center">
                    <span>Add category</span> <button wire:click="is_add" type="button" class="btn btn-primary"> Add
                    </button>
                </div>

                <div class=" search_input_box d-flex flex-row">
                    <input type="search" wire:model.live="search" placeholder="search" class="w-100 p-2 fs-16 kodchasan-regular" >
                    <span wire:click='searchReset' id="searchExit"
                        class="d-inline-block icon_holdr pointer">
                        <svg width="100%" height="100%" fill="currentColor" class="bi bi-x" viewBox="0 0 16 16">
                            <path
                                d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708">
                            </path>
                        </svg>
                    </span>
                </div>
            </div>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Category</th>
                        <th scope="col">Image</th>
                        <th scope="col">Slug</th>
                        <th scope="col">Handle</th>
                    </tr>
                </thead>

                <tbody>
                    @if (strlen($this->search) > 2)
                        <div wire:loading>
                            Searching...
                        </div>
                        @foreach ($this->result_result as $item)
                            <tr wire:key='{{$item->id}}'>
                                <th scope="row">{{$loop->index + 1}}</th>
                                <td> <button wire:click="callChild({id:{{$item->id}}})"
                                        class="btn primary-color">{{$item->name}}</button> </td>
                                <td>
                                    <div class="list_product_img">
                                        @if ($item->image)
                                        <img class=" img-full" src="{{route('img',$item->image)}}" alt="">
                                        @endif
                                    </div>
                                </td>
                                <td>{{$item->slug}}</td>
                                <td>
                                    <button wire:click="category_del({id:{{$item->id}}})"
                                        wire:confirm='Are you sure you want to delete this Category?'>Delete</button>
                                    <button wire:click="category_update({id:{{$item->id}}})">Up date</button>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        @foreach ($this->categories as $item)
                            <tr wire:key='{{$item->id}}'>
                                <th scope="row">{{$loop->index + 1}}</th>
                                <td> <button wire:click="callChild({id:{{$item->id}}})"
                                        class="btn primary-color">{{$item->name}}</button> </td>
                                <td>
                                    <div class="list_product_img">
                                        @if ($item->image)
                                        <img class=" img-full" src="{{route('img',$item->image)}}" alt="">
                                        @endif
                                    </div>
                                </td>
                                <td>{{$item->slug}}</td>
                                <td>
                                    <button wire:click="category_del({id:{{$item->id}}})"
                                        wire:confirm='Are you sure you want to delete this Category?'>Delete</button>
                                    <button wire:click="category_update({id:{{$item->id}}})">Up date</button>
                                </td>
                            </tr>
                        @endforeach
                        
                    @endif


                </tbody>

            </table>

        </div>


        <script>

        </script>

    </div>
    <!-- contents -->

</section>

<style>
    th,
    td {
        color: var(--primary-color);
        font-family: "Kodchasan", sans-serif;
    }

    .popup {
        top: 0;
        left: 0;
    }

    .msg {
        width: 300px;
        height: 300px;
        background-color: red;
    }
</style>