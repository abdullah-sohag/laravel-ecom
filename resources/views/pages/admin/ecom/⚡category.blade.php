<?php
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;
use App\Models\Category;


new
#[Layout('layouts::admin')]
 class extends Component
{
    public $modal =false;
    public $update = null;
    public $parent_id = null;
    public $parentArray = [];
   
    #[Rule('required')]
    public $name = '';

    public function add(){
        
        $this->validate();
        if ($this->update) {
            $this->update->name = $this->name;
            $this->update->update();
            $this->update = null;
            $this->js("alert('Category Update success')");
        } else {
            if ($this->parent_id) {
                // dd(intval($this->parent_id));                
                Category::create(['name'=>$this->name,'parent_id'=> intval($this->parent_id)]);
            } else {
                
                Category::create($this->only(['name']));
            }
            
            $this->js("alert('Category Add success')");        
        }
        
        $this->name = '';
        $this->modal =false;
        // $this->reset();
    }

    public function category_del($id){
        $item_category = Category::where('id',$id)->first();
        if ($item_category) {
            $item_category->delete();
        }
    
    }
    
    public function category_update($id){
        $this->modal =true;
        $this->update = Category::where('id',$id)->first();
        $this->name = $this->update->name;
        
    }

    public function callChild($id){
        $this->parent_id = $id['id'];
        $this->parentArray[] = $id['id'];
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

    <!-- content indicator -->
    <div class="row g-2 p-2">

        <div class=" position-relative h-100">
            {{-- pop up --}}
            <div wire:show="modal" class=" position-absolute w-100 popup secondary-bg center-flex shadow-lg">

                <div class=" w-75">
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
                            <button type="submit" class="btn btn-primary form-control"> <span>Submit</span> <span
                                    wire:loading>....</span></button>
                        </div>

                    </form>
                </div>

            </div>
            {{-- -/ pop up --}}

            <div wire:show="parent_id">
                <div class=" kodchasan-regular primary-color d-flex gap-2 align-items-center">
                    @foreach ($this->callParent as $k=>$v)
                    <button wire:click="asinParent({{$v->parent_id }})" type="button" class="btn btn-primary"> {{$v->name}} </button>
                        
                    @endforeach
                </div>
            </div>

            <div class=" kodchasan-regular primary-color d-flex gap-2 align-items-center">
                <span>Add category</span> <button wire:click="modal = true" type="button" class="btn btn-primary"> Add
                </button>

            </div>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Category</th>
                        <th scope="col">Slug</th>
                        <th scope="col">Handle</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($this->categories as $item)
                    <tr wire:key='{{$loop->index}}'>
                        <th scope="row">{{$loop->index + 1}}</th>
                        <td> <button wire:click="callChild({id:{{$item->id}}})"
                                class="btn primary-color">{{$item->name}}</button> </td>
                        <td>{{$item->slug}}</td>
                        <td>
                            <button wire:click="category_del({id:{{$item->id}}})"
                                wire:confirm='Are you sure you want to delete this post?'>Delete</button>
                            <button wire:click="category_update({id:{{$item->id}}})">Up date</button>
                        </td>
                    </tr>
                    @endforeach


                </tbody>

            </table>

        </div>


        <script>

        </script>

    </div>
    <!-- content indicator -->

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