<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Product_Brand;
use Livewire\Attributes\Validate;
use Livewire\WithFileUploads;
use Livewire\Attributes\Computed;

new
#[Layout('layouts::admin')]
 class extends Component
{
    use WithFileUploads;

    public $popup = false;
    public $update = false;
    public $update_brand_img = '';
    public $update_brand_id = '';
    #[Validate('required|unique:product__brands,id')]
    public $brand_name = '';
    #[Validate('image|max:1024')]
    public $brand_img = '';
    
    public function add(){
        $this->popup = true;
        $this->update = false;
        $this->brand_img = '';
        $this->brand_name = '';
        $this->update_brand_img = '';
        $this->update_brand_id = '';
    }

    public function close(){
        $this->popup = false;
    }

    public function brand_add(){
        $this->validate();

        if ($this->brand_img) {
            $imgName = 'Brand-'.time().'-'.$this->brand_img->getClientOriginalName();
            $imgPath = $this->brand_img->storeAs('images',$imgName);

            Product_Brand::create([
                'brand'=>$this->brand_name,
                'image'=>$imgName
            ]);
        } else {
            Product_Brand::create([
            'brand'=>$this->brand_name,
            ]);
        }

        $this->pull(['brand_name','brand_img']);
        $this->popup = false;
        $this->dispatch("swal.alete", title: 'Success', message: "Brand is created successfuly", icon: 'sucess');
        
    }

    public function editBrand($id){
        $this->update_brand_id = $id;
        $up_brand = Product_Brand::where('id',$id)->first();
        $this->brand_name = $up_brand->brand;
        $this->update_brand_img = $up_brand->image;

        $this->update = true;
        $this->popup = true;
    }

    public function update_brand(){
        $brand = Product_Brand::where('id',$this->update_brand_id)->first();
        $this->validate();
        $brand->brand = $this->brand_name;

        if ($this->brand_img) {
            if ($brand->image && Storage::exists("/images/".$brand->image)) {
                unlink(base_path("storage/app/private/images/".$brand->image));
            }
            $imgNameU = 'Brand-'.time().'-'.$this->brand_img->getClientOriginalName();
            $imgPath = $this->brand_img->storeAs('images',$imgNameU);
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

            <p class=" h2">Brand <button wire:click='add' class="btn btn-primary">Add</button>
            </p>

            <!-- poppu form -->
            <div class=" position-relative ">
                <div wire:show='popup' class=" position-absolute w-100 secondary-bg primary-color">
                    <div class=" center-flex">
                        <button wire:click='close' class="btn btn-danger">Close</button>
                    </div>
                    <div>
            
                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Brand Name</label>
                            <input type="text" class="form-control" wire:model.live.blur='brand_name' placeholder="Brand Name">
                            @error('brand_name')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>
            
                                    
                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Brand Image</label>
                            <div class="row">
                                <div class=" col-7">
                                    <input type="file" wire:model.live.blur='brand_img' class="form-control" placeholder="Brand Image">
                                </div>
            
                                <div class=" col-5">
                                    @if ($brand_img)
                                    <img class="up_img" src="{{$brand_img->temporaryUrl()}}">
                                    @else
                                    <img class="up_img" src="{{route('img',$update_brand_img)}}">
                                    @endif
                                </div>
            
            
            
                            </div>
            
                            @error('img')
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
    
            @foreach ($this->brand_list() as $item)
            <tr wire:key='{{$loop->index}}'>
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
                        wire:confirm='Are you sure you want to delete this Product SKU?'>Delete</button>
                </td>
            </tr>
            @endforeach
    
    
    
        </tbody>
    
    
    
    </table>

    
</section>