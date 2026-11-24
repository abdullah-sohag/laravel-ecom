<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;
use App\Models\slide_baner;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

new
#[Layout('layouts::admin')]
class extends Component
{
    use WithFileUploads;

    public $popup = false;
    public $update = false;

    public $img, $url, $update_id,$update_slide_img;

    

    public function add(){
        $this->popup = true;
        $this->update = false;
        $this->reseter();
    }

    public function close(){
        $this->popup = false;
        $this->update = false;
    }

    public function reseter(){
        $this->img = '';
        $this->url = '';
        $this->update_id = '';
        $this->update_slide_img = '';
    }

    public function slider_add(){
        $this->validate([
            'img'=>'image|required|max:5024',
            'url'=>'required|unique:slide_baners'
        ]);

        $new_slide_baner = new slide_baner();
        $new_slide_baner->url = $this->url;
        if ($this->img) {
            // $imgName = 'Slider-'.time().'-'.$this->img->getClientOriginalName();
            // $imgPath = $this->img->storeAs('images',$imgName);
            // $new_slide_baner->img = $imgName;
            $imgPath = $this->img->store('images','public');
            $new_slide_baner->img = $imgPath;
            
        } 
        $new_slide_baner->save();
        
        $this->reseter();
        $this->popup = false;
        $this->dispatch("swal.msg", title: 'Success', message: "Slider has been created successfuly", icon: 'sucess');
        
    }

    public function editSlide($id){
        $this->update_id = $id;
        $up_slide = slide_baner::where('id',$id)->first();
        $this->update_slide_img = $up_slide->img;
        $this->url = $up_slide->url;

        $this->popup = true;
        $this->update = true;

    }

    public function update_slider(){
        
        $slide = slide_baner::where('id',$this->update_id)->first();
        
        $valid_check = Validator::make(
            ['img'=>$this->img,'url'=>$this->url],
           ['img'=>['max:5024','image'],'url'=>['required',Rule::unique('slide_baners')->ignore($this->update_id)]],
        );
        $valid_check->validate();


        if ($this->img) {
            // if ($slide->img && Storage::exists("/images/".$slide->img)) {
            //     unlink(base_path("storage/app/private/images/".$slide->img));
            // }
            // $imgName = 'Slider-'.time().'-'.$this->img->getClientOriginalName();
            // $imgPath = $this->img->storeAs('images',$imgName);
            // $slide->img = $imgName;

            if ($slide->img && Storage::disk('public')->exists($slide->img)) {
                Storage::disk('public')->delete($slide->img);            
            }
            $img_path = $this->img->store('images','public');
            $slide->img = $img_path;
        }
        $slide->url =  $this->url;
        $slide->update();
        $this->reseter();
        $this->popup = false;
        $this->update = false;
        $this->dispatch("swal.msg", title: 'Success', message: "Slider has been update successfuly", icon: 'sucess');
    }

    public function deleteSlide($id){
        if ($slide = slide_baner::where('id',$id)->first()) {
            // if ($slide->img && Storage::exists("/images/".$slide->img)) {
            //     unlink(base_path("storage/app/private/images/".$slide->img));
            // }
            if ($slide->img && Storage::disk('public')->exists($slide->img)) {
                Storage::disk('public')->delete($slide->img);
            }

        $slide->delete();
        $this->dispatch("swal.msg", title: 'Success', message: "Slide has been Deleted successfuly", icon: 'sucess');
        }
    }

    #[Computed]
    public function slider_list(){
        return slide_baner::get();
    }
};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Slide Banar Setting' />
    <!-- -/page title -->

    <div class="row my-2">
            <div class=" col">
        
                <p class=" h2">Slider baner <button wire:click="add" class="btn btn-primary">Add</button>
                </p>
        
                <!-- poppu form -->
                <div class=" position-relative ">
                    <div wire:show='popup' class=" position-absolute w-100 secondary-bg primary-color">
                        <div class=" center-flex">
                            <button wire:click="close" class="btn btn-danger">Close</button>
                        </div>
                        <div>
        
                            <div class="form-group w-75 mb-2">
                                <label class=" kodchasan-regular fs-18">Slider Path</label>
                                <input type="text" class="form-control" wire:model.live.blur='url' placeholder="">
                                @error('url')
                                <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                @enderror
                            </div>
        
                            <div class="form-group">
                                <label class=" kodchasan-regular fs-18">Slider Image</label>
                                <div class="row">
                                    <div class=" col-7">
                                        <input type="file" wire:model.live.blur='img' class="form-control"
                                            placeholder="Brand Image">
                                    </div>
        
                                    <div class=" col-5">
                                        @if ($img)
                                            @php
                                                $canPreview = in_array($img->guessExtension(),['png','jpg','jpeg'])
                                            @endphp
                                            @if ($canPreview)                                                
                                            <img class="up_img" src="{{$img?->temporaryUrl()}}">
                                            @endif
                                        @else
                                            <img class="up_img" src="{{asset('storage/'.$update_slide_img)}}">
                                        @endif
                                    </div>
        
        
        
                                </div>
        
                                @error('img')
                                <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                @enderror
                            </div>

                            
        
                            <div class="form-group">
                                <button wire:loading.attr="disabled" @if ($this->update)
                                    wire:click='update_slider'
                                    @else
                                    wire:click='slider_add'
                                    @endif
                                    class="btn btn-primary form-control"> <span wire:loading.remove>Submit</span> <span
                                        wire:loading>....</span></button>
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
        
                @foreach ($this->slider_list() as $item)
                <tr wire:key='{{$loop->index}}'>
                    <th scope="row">{{$loop->index + 1}}</th>
                    <td class=" primary-color"> {{$item->url}} </td>
                    <td class=" primary-color">
                        <div class="list_product_img">
                            @if ($item->img)
                            <img class=" img-full" src="{{asset('storage/'.$item->img)}}" alt="">
                            @endif
                        </div>
                    </td>
                    <td class=" primary-color">
                        <button wire:click="editSlide('{{$item->id}}')">Edit</button>
                        <button wire:click="deleteSlide('{{$item->id}}')"
                            wire:confirm='Are you sure you want to delete This?'>Delete</button>
                    </td>
                </tr>
                @endforeach
        
        
        
            </tbody>
        
        
        
        </table>


</section>