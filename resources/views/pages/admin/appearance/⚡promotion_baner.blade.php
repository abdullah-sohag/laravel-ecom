<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;
use App\Models\promotion_baner;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

new
#[Layout('layouts::admin')]
class extends Component
{
    use WithFileUploads;

    public $popup = false;
    public $update = false;

    public $img, $url, $update_id,$update_promotion_img;

    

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
        $this->update_promotion_img = '';
    }

    public function promotion_add(){
        $this->validate([
            'img'=>'image|required|max:5024',
            'url'=>'required|unique:promotion_baners'
        ]);

        $new_promotion_baner = new promotion_baner();
        $new_promotion_baner->url = $this->url;

        if ($this->img) {
            // $imgName = 'Promotion-'.time().'-'.$this->img->getClientOriginalName();
            // $imgPath = $this->img->storeAs('images',$imgName);
            // $new_promotion_baner->img = $imgName;

            $imgPath = $this->img->store('images','public');
            $new_promotion_baner->img = $imgPath;

        } 
        $new_promotion_baner->save();
        
        $this->reseter();
        $this->popup = false;
        $this->dispatch("swal.msg", title: 'Success', message: "Promotion has been Added successfuly", icon: 'sucess');
        
    }

    public function editPromotion($id){
        $this->update_id = $id;
        $up_promotion = promotion_baner::where('id',$id)->first();
        $this->update_promotion_img = $up_promotion->img;
        $this->url = $up_promotion->url;

        $this->popup = true;
        $this->update = true;

    }

    public function update_promotion(){
        
        $promotion = promotion_baner::where('id',$this->update_id)->first();
        
        $valid_check = Validator::make(
            ['img'=>$this->img,'url'=>$this->url],
           ['img'=>['max:5024','image'],'url'=>['required',Rule::unique('promotion_baners')->ignore($this->update_id)]],
        );
        $valid_check->validate();


        if ($this->img) {
            // if ($promotion->img && Storage::exists("/images/".$promotion->img)) {
            //     unlink(base_path("storage/app/private/images/".$promotion->img));
            // }
            // $imgName = 'Promotion-'.time().'-'.$this->img->getClientOriginalName();
            // $imgPath = $this->img->storeAs('images',$imgName);
            // $promotion->img = $imgName;

            if ($promotion->img && Storage::disk('public')->exists($promotion->img)) {
                Storage::disk('public')->delete($promotion->img);
            
            }
            $img_path = $this->img->store('images','public');
            $promotion->img = $img_path;
        }
        $promotion->url =  $this->url;
        $promotion->update();
        $this->reseter();
        $this->popup = false;
        $this->update = false;
        $this->dispatch("swal.msg", title: 'Success', message: "Promotion has been updated successfuly", icon: 'sucess');
    }

    public function deletePromotion($id){
        if ($promotion = promotion_baner::where('id',$id)->first()) {
            // if ($promotion->img && Storage::exists("/images/".$promotion->img)) {
            //     unlink(base_path("storage/app/private/images/".$promotion->img));
            // }
            if ($promotion->img && Storage::disk('public')->exists($promotion->img)) {
                Storage::disk('public')->delete($promotion->img);
            }
        $promotion->delete();
        $this->dispatch("swal.msg", title: 'Success', message: "Promotion has been Delete successfuly", icon: 'sucess');
        }
    }

    #[Computed]
    public function slider_list(){
        return promotion_baner::get();
    }
};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Promotion Banar Setting' />
    <!-- -/page title -->

    <div class="row my-2">
        <div class=" col">

            <p class=" h2">Promotion baner <button wire:click="add" class="btn btn-primary">Add</button>
            </p>

            <!-- poppu form -->
            <div class=" position-relative ">
                <div wire:show='popup' class=" position-absolute w-100 secondary-bg primary-color">
                    <div class=" center-flex">
                        <button wire:click="close" class="btn btn-danger">Close</button>
                    </div>
                    <div>

                        <div class="form-group w-75 mb-2">
                            <label class=" kodchasan-regular fs-18">Promotion Path</label>
                            <input type="text" class="form-control" wire:model.live.blur='url' placeholder="">
                            @error('url')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Promotion Image</label>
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
                                    {{-- <img class="up_img" src="{{route('img',$update_promotion_img)}}"> --}}
                                    <img class="up_img" src="{{asset('storage/'.$update_promotion_img)}}">
                                    @endif
                                </div>



                            </div>

                            @error('img')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>



                        <div class="form-group">
                            <button wire:loading.attr="disabled" @if ($this->update)
                                wire:click='update_promotion'
                                @else
                                wire:click='promotion_add'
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
                <th scope="col">Path</th>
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
                    <button wire:click="editPromotion('{{$item->id}}')">Edit</button>
                    <button wire:click="deletePromotion('{{$item->id}}')"
                        wire:confirm='Are you sure you want to delete This?'>Delete</button>
                </td>
            </tr>
            @endforeach



        </tbody>



    </table>


</section>