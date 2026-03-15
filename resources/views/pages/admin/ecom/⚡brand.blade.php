<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Product_Brand;
use Livewire\Attributes\Validate;
use Livewire\WithFileUploads;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Url;

new
#[Layout('layouts::admin')]
 class extends Component
{
    use WithFileUploads;

    public $popup = false;
    public $update = false;
    public $update_brand_img = '';
    public $update_brand_id = '';
    #[Validate('required|unique:product__brands')]
    public $brand = '';
    #[Validate('image|max:1024')]
    public $image = '';
    
    public function add(){
        $this->popup = true;
        $this->update = false;
        $this->image = '';
        $this->brand = '';
        $this->update_brand_img = '';
        $this->update_brand_id = '';
    }

    public function close(){
        $this->popup = false;
    }

    public function brand_add(){
        $this->validate();

        if ($this->image) {
            $imgName = 'Brand-'.time().'-'.$this->image->getClientOriginalName();
            $imgPath = $this->image->storeAs('images',$imgName);

            Product_Brand::create([
                'brand'=>$this->brand,
                'image'=>$imgName
            ]);
        } else {
            Product_Brand::create([
            'brand'=>$this->brand,
            ]);
        }

        $this->pull(['brand','image']);
        $this->popup = false;
        $this->dispatch("swal.alete", title: 'Success', message: "Brand is created successfuly", icon: 'sucess');
        
    }

    public function editBrand($id){
        $this->update_brand_id = $id;
        $up_brand = Product_Brand::where('id',$id)->first();
        $this->brand = $up_brand->brand;
        $this->update_brand_img = $up_brand->image;

        $this->update = true;
        $this->popup = true;
    }

    public function update_brand(){
        $brand = Product_Brand::where('id',$this->update_brand_id)->first();
        $valid_check = Validator::make(
            ['brand'=>$this->brand,'image'=>$this->image],
            ['brand'=>['required',Rule::unique('product__brands')->ignore($this->update_brand_id)],'image'=>'image|max:1024'],
        );
        $valid_check->validate();
        $brand->brand = $this->brand;

        if ($this->image) {
            if ($brand->image && Storage::exists("/images/".$brand->image)) {
                unlink(base_path("storage/app/private/images/".$brand->image));
            }
            $imgNameU = 'Brand-'.time().'-'.$this->image->getClientOriginalName();
            $imgPath = $this->image->storeAs('images',$imgNameU);
            $brand->image = $imgNameU;
        }

        $brand->update();

        $this->update = false;
        $this->popup = false;
        $this->dispatch("swal.alete", title: 'Success', message: "Brand is updated successfuly", icon: 'sucess');
    }

    public function deleteBrand($id){
        if ($brand = Product_Brand::where('id',$id)->first()) {
            if ($brand->image && Storage::exists("/images/".$brand->image)) {
                unlink(base_path("storage/app/private/images/".$brand->image));
            }
            $brand->delete();
            $this->dispatch("swal.alete", title: 'Success', message: "Brand Delete successfuly", icon: 'sucess');
        }
    }

    #[Url(history: true)]
    public $search = '';
    
    public function searchReset(){
        $this->search = '';
    }
    #[Computed]
    public function result_result(){
        if (strlen($this->search) > 2) {
            return Product_Brand::where('brand','like','%'.$this->search.'%')->get();
        
        }else {
            return [];
        }
    }

    #[Computed]
    public function brand_list(){
        return Product_Brand::get();
    }

};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Brand' />
    <!-- -/page title -->

    <div class="row my-2">
        <div class=" col">

            <div class="d-flex justify-content-between align-items-center">
                <p class=" h2">Brand <button wire:click='add' class="btn btn-primary">Add</button>
                </p>

                <div class=" search_input_box d-flex flex-row">
                    <input type="search" wire:model.live="search" placeholder="search" class="w-100 p-2 fs-16 kodchasan-regular">
                    <span wire:click='searchReset' id="searchExit" class="d-inline-block icon_holdr pointer">
                        <svg width="100%" height="100%" fill="currentColor" class="bi bi-x" viewBox="0 0 16 16">
                            <path
                                d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708">
                            </path>
                        </svg>
                    </span>
                </div>

            </div>

            <!-- poppu form -->
            <div class=" position-relative ">
                <div wire:show='popup' class=" position-absolute w-100 secondary-bg primary-color">
                    <div class=" center-flex">
                        <button wire:click='close' class="btn btn-danger">Close</button>
                    </div>
                    <div>
            
                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Brand Name</label>
                            <input type="text" class="form-control" wire:model.live.blur='brand' placeholder="Brand Name">
                            @error('brand')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>
            
                                    
                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Brand Image</label>
                            <div class="row">
                                <div class=" col-7">
                                    <input type="file" wire:model.live.blur='image' class="form-control" placeholder="Brand Image" accept=".jpg,.png,.jpeg">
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
                                    <img class="up_img" src="{{route('img',$update_brand_img)}}">
                                    @endif
                                </div>
            
            
            
                            </div>
            
                            @error('image')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>
            
                        <div class="form-group">
                            <button @if ($this->update)
                                wire:click='update_brand'
                                @else
                                wire:click='brand_add'
                                @endif
                                class="btn btn-primary form-control"> <span>Submit</span> <span wire:loading>....</span></button>
                        </div>
            
                    </div>
                </div>
            </div>
            <!-- -/ poppu form -->

        </div>
    </div>

    <table class="table table-striped primary-color">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Brand Name</th>
                <th scope="col">Image</th>
                <th scope="col">action</th>
            </tr>
        </thead>
    
        <tbody>
    
            @if (strlen($this->search) > 2)
                <div wire:loading>
                    Searching...
                </div>
                @foreach ($this->result_result() as $item)
                    <tr wire:key='{{$item->id}}'>
                        <th scope="row">{{$loop->index + 1}}</th>
                        <td class=" primary-color"> {{$item->brand}} </td>
                        <td class=" primary-color">
                            <div class="list_product_img">
                                @if ($item->image)
                                <img class=" img-full" src="{{route('img',$item->image)}}" alt="">
                                @endif
                            </div>
                        </td>
                        <td class=" primary-color">
                            <button wire:click="editBrand('{{$item->id}}')">Edit</button>
                            <button wire:click="deleteBrand('{{$item->id}}')"
                                wire:confirm='Are you sure you want to delete this ?'>Delete</button>
                        </td>
                    </tr>
                @endforeach
            @else
                
                @foreach ($this->brand_list() as $item)
                    <tr wire:key='{{$item->id}}'>
                        <th scope="row">{{$loop->index + 1}}</th>
                        <td class=" primary-color"> {{$item->brand}} </td>
                        <td class=" primary-color">
                            <div class="list_product_img">
                                @if ($item->image)
                                <img class=" img-full" src="{{route('img',$item->image)}}" alt="">
                                @endif
                            </div>
                        </td>
                        <td class=" primary-color">
                            <button wire:click="editBrand('{{$item->id}}')">Edit</button>
                            <button wire:click="deleteBrand('{{$item->id}}')"
                                wire:confirm='Are you sure you want to delete this ?'>Delete</button>
                        </td>
                    </tr>
                @endforeach
            @endif
    
    
    
        </tbody>
    
    
    
    </table>

    
</section>