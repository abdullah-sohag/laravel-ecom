<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\postcategory;

new 
#[Layout('layouts::admin')]
class extends Component
{
    use WithFileUploads;

    public $popup, $update, $update_id, $name, $image, $update_category_img;

    public $search;
    public $parent_id = null;
    public $parentArray = [];

    public function add(){
        $this->popup = true;
        $this->update = false;
        $this->refresh();
        $this->update_id = '';
        $this->update_category_img = '';
    }

    public function refresh(){
        $this->name = '';
        $this->image = '';
        
    }

    public function close(){
        $this->popup = false;
        $this->refresh();
        $this->update_id = '';
        $this->parent_id = null;
    }

    public function add_category(){
        $valid_check = Validator::make(
        [
        'name'=>$this->name,
        'image'=>$this->image,
        ],
        [
        'name'=>'required|unique:postcategories',
        'image'=>'image|max:1024',
        ]
        );
        
        $valid_check->validate();
        
        $category = new postcategory();
        $category->name = $this->name;

        if ($this->parent_id) {
            $category->parent_id = $this->parent_id;
        }

        if ($this->image) {
            // $imgName = 'Blog-category-'.time().'-'.$this->image->getClientOriginalName();
            // $imgPath = $this->image->storeAs('images',$imgName);
            // $category->image = $imgName;
            $imgPath = $this->image->store('images','public');
            $category->image = $imgPath;
        
        }
        $category->save();
        $this->popup = false;
        $this->refresh();
        // $this->parent_id = null;
        $this->dispatch("swal.msg", title: 'Success', message: "Category has been created successfuly", icon: 'sucess');

    }

    public function delete($id){
        $category = postcategory::find($id);
        // if ($category->image && Storage::exists("/images/".$category->image)) {
        //     unlink(base_path("storage/app/private/images/".$category->image));
        // }
        if ($category->image && Storage::disk('public')->exists($category->image)) {
            Storage::disk('public')->delete($category->image);
        }
        $category->delete();
        $this->dispatch("swal.msg", title: 'Success', message: "category has been Deleted successfuly", icon: 'sucess');
    }

    public function edit($id){
        $this->update = true;
        $this->popup = true;
        $this->update_id = $id;

        $editCategory = postcategory::find($id);
        $this->name = $editCategory->name;
        $this->update_category_img = $editCategory->image;
        
    }

    public function update_category(){
        $valid_check = Validator::make(
        [
        'name'=>$this->name,
        'image'=>$this->image,
        ],
        [
        'name'=>['required',Rule::unique('postcategories')->ignore($this->update_id)],
        'image'=>'image|max:1024|nullable',
        ]
        );
        
        $valid_check->validate();

        $updateCategory = postcategory::find($this->update_id);

        $updateCategory->name = $this->name;

        if ($this->image) {
        // if ($updateCategory->image && Storage::exists("/images/".$updateCategory->image)) {
        //     unlink(base_path("storage/app/private/images/".$updateCategory->image));
        // }
            // $imgNameU = 'Blog-category-'.time().'-'.$this->image->getClientOriginalName();
            // $imgPath = $this->image->storeAs('images',$imgNameU);
            // $updateCategory->image = $imgNameU;
            if ($updateCategory->image && Storage::disk('public')->exists($updateCategory->image)) {
                Storage::disk('public')->delete($updateCategory->image);
            }
            $img_path = $this->image->store('images','public');
            $updateCategory->image = $img_path;
        }
        $updateCategory->update();

        $this->update = false;
        $this->popup = false;
        $this->update_id = '';
        $this->refresh();
        $this->dispatch("swal.msg", title: 'Success', message: "Category has been updated successfuly", icon: 'sucess');
    }

    public function selectParent($id){
        $this->parent_id = $id;
        $this->parentArray[] = $id;

        $this->search = '';
    }

    #[Computed]
    public function callParent(){
        $menu = [];
        if ($this->parent_id) {
            foreach ($this->parentArray as $item) {
                $menu[] = postcategory::where('id',$item)->first();
            }        
        }
        return $menu;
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

    public function postCategory_list(){
        return postcategory::where('parent_id',$this->parent_id)
        ->when($this->search,function($q){
            $q->where('name','like','%'.$this->search.'%');
        })
        ->paginate(6);
    }

};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Post Category' />
    <!-- -/page title -->

    <div class="row my-2">
        <div class="col">

            <div wire:show="parent_id">
                <div class=" kodchasan-regular primary-color d-flex gap-2 align-items-center">
                    @foreach ($this->callParent() as $item)
                    <button wire:click="asinParent({{$item->parent_id }})" type="button" class="btn btn-primary"> {{$item->name}}
                    </button>
            
                    @endforeach
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <p class=" h2">Category <button wire:click='add' class="btn btn-primary">Add</button>
                </p>
            
                <div class=" search_input_box d-flex flex-row">
                    <input type="search" wire:model.live.debounce.700ms="search" placeholder="search"
                        class="w-100 p-2 fs-16 kodchasan-regular">
            
                </div>
            
            </div>

            <!-- poppu form -->
            <div class=" position-relative ">
                <div wire:show='popup' class=" position-absolute w-100 secondary-bg primary-color">
                    <div class=" center-flex">
                        <button wire:click='close' class="btn btn-danger">Close</button>
                    </div>
                    <div>
            
                        <div class="form-group p-2">
                            <label class=" kodchasan-regular fs-18">Category Name</label>
                            <input type="text" class="form-control" wire:model.live.blur='name' placeholder="Post categorty">
                            @error('name')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>
            
                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Brand Image</label>
                            <div class="row">
                                <div class=" col-7">
                                    <input type="file" wire:model.live.blur='image' class="form-control" placeholder="Brand Image"
                                        accept=".jpg,.png,.jpeg">
                                </div>
                        
                                <div class=" col-5">
                                    @if ($image)
                                    @php
                                    $canPreview = in_array($image->guessExtension(),['png','jpg','jpeg'])
                                    @endphp
                                    @if ($canPreview)
                                    <img class="up_img" src="{{$image->temporaryUrl()}}">
                                    @endif
                        
                                    @else
                                    <img class="up_img" src="{{asset('storage/'.$update_category_img)}}">
                                    @endif
                                </div>
                        
                        
                        
                            </div>
                        
                            @error('image')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>
            
                        <div class="form-group">
                            <button wire:loading.attr="disabled" @if ($this->update)
                                wire:click='update_category'
                                @else
                                wire:click='add_category'
                                @endif
                                class="btn btn-primary form-control"> <span wire:loading.remove>Submit</span> <span wire:loading>....</span></button>
                        </div>
            
                    </div>
                </div>
            </div>
            <!-- -/ poppu form -->

            <table class="table table-striped primary-color">

                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Category</th>
                        <th scope="col">Image</th>
                        <th scope="col">Action</th>
                        
                    </tr>
                </thead>

                @foreach ($this->postCategory_list() as $item)
                <tbody>
                    <tr wire:key='{{$item->id}}'>
                        <th scope="row">{{$loop->index + 1}}</th>
                        <td class=" primary-color"> <button wire:click="selectParent({{$item->id}})">{{$item->name}}</button> </td> 
                        <td class=" primary-color">
                            <div class="list_product_img">
                                @if ($item->image)
                                <img class=" img-full" src="{{asset('storage/'.$item->image)}}" alt="">
                                @endif
                            </div>
                        </td> 
                        
                        <td class=" primary-color">
                            <button wire:click="delete({{$item->id}})">Delete</button>
                            <button wire:click="edit('{{$item->id}}')">Edit</button>
                        </td>
                    </tr>
                </tbody>                
                @endforeach

                <tfoot>
                    <tr>
                        <td colspan="2" class=" text-center">
                            <div class="pagination">
                                {{$this->postCategory_list()->links()}}
                            </div>
                        </td>
                    </tr>
                </tfoot>

            </table>

        </div>
    </div>

</section>