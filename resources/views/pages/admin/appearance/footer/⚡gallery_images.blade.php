<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use Illuminate\Support\Facades\Validator;
use App\Models\footer_images;
use Livewire\WithFileUploads;
use Livewire\Attributes\Computed;

new
#[Layout('layouts::admin')]
class extends Component
{
    use WithFileUploads;
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    public $popup = false;
    public $update = false;

    public $url, $img, $update_id, $update_footer_img ;


    public function add(){
        $this->popup = true;
        $this->update = false;
        $this->refresh();
        $this->update_id = '';
    }

    public function close(){
        $this->popup = false;
        $this->refresh();
        $this->update_id = '';
    }

    public function refresh(){
        $this->reset(['url','img']);
    }

    public function add_footer_img(){
        $valid_check = Validator::make(
            [
            'url'=>$this->url,
            'img'=>$this->img,
            ],
            [
            'url'=>'required',
            'img'=>'required|image|max:1024',
            ]
        );
        $valid_check->validate();

        $footerImg = new footer_images();
        $footerImg->url = $this->url;
        if ($this->img) {
            $imgName = 'FooterImg-'.time().'-'.$this->img->getClientOriginalName();
            $imgPath = $this->img->storeAs('images',$imgName);
            $footerImg->img = $imgName;
        }
        $footerImg->save();

        $this->popup = false;
        $this->refresh();
        $this->dispatch("swal.alete", title: 'Success', message: "Footer Images is Added", icon: 'sucess');

    }

    public function editFooterImage($id){
        $this->update = true;
        $this->popup = true;
        $this->update_id = $id;

        $edit_fImg = footer_images::where('id',$id)->first();
        $this->update_footer_img = $edit_fImg->img;
        $this->url = $edit_fImg->url;
    }

    public function updateFooterImage(){
        $valid_checkU = Validator::make(
            [
            'url'=>$this->url,
            'img'=>$this->img
            ],
            [
            'url'=>'required',
            'img'=>'max:1024'
            ]
        );
        $valid_checkU->validate();

        $update_fImg = footer_images::where('id',$this->update_id)->first();

        $update_fImg->url = $this->url;
        if ($this->img) {
            if ($update_fImg->img && Storage::exists("/images/".$update_fImg->img)) {
                unlink(base_path("storage/app/private/images/".$update_fImg->img));
            }
            $imgNameU = 'FooterImg-'.time().'-'.$this->img->getClientOriginalName();
            $imgPath = $this->img->storeAs('images',$imgNameU);
            $update_fImg->img = $imgNameU;
        }

        $update_fImg->update();

        $this->update = false;
        $this->popup = false;
        $this->update_id = '';
        $this->refresh();
        $this->dispatch("swal.alete", title: 'Success', message: "Footer Images is updated", icon: 'sucess');
    }

    public function deleteFooterImage($id){
        if ($footerImg = footer_images::where('id',$id)->first()) {
            if ($footerImg->img && Storage::exists("/images/".$footerImg->img)) {
                unlink(base_path("storage/app/private/images/".$footerImg->img));
            }
            $footerImg->delete();
            $this->dispatch("swal.alete", title: 'Success', message: "footerImg Delete successfuly", icon: 'sucess');
        }
    }

    #[Computed]
    public function footer_images_list(){
        return footer_images::paginate(6);
    }

    #[Url(history: true)]
    public $search = '';
    
    #[Computed]
    public function search_result(){
        if (strlen($this->search) > 2) {
            $this->resetPage();
            return footer_images::where('url','like','%'.$this->search.'%')->paginate(6);
        
        }else {
            return [];
        }
    }

    
};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Footer images' />
    <!-- -/page title -->

    <div class=" row my-2">
        <div>

            <div class="d-flex justify-content-between align-items-center">
                <p class=" h2">Image <button wire:click='add' class="btn btn-primary">Add</button>
                </p>
            
                <div class=" search_input_box d-flex flex-row">
                    <input type="search" wire:model.live="search" placeholder="search" class="w-100 p-2 fs-16 kodchasan-regular">
            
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
                            <label class=" kodchasan-regular fs-18">Url</label>
                            <input type="text" class="form-control" wire:model.live.blur='url' placeholder="target url">
                            @error('url')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>
            
                        
            
                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Footer Image</label>
                            <div class="row">
                                <div class=" col-7">
                                    <input type="file" wire:model.live.blur='img' class="form-control" placeholder="Footer image"
                                        accept=".jpg,.png,.jpeg">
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
                                    <img class="up_img" src="{{route('img',$update_footer_img)}}">
                                    @endif
                                </div>
                        
                        
                        
                            </div>
                        
                            @error('img')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>
            
            
            
                        <div class="form-group">
                            <button @if ($this->update)
                                wire:click='updateFooterImage'
                                @else
                                wire:click='add_footer_img'
                                @endif
                                class="btn btn-primary form-control"> <span>Submit</span> <span wire:loading>....</span></button>
                        </div>
            
                    </div>
                </div>
            </div>
            <!-- -/ poppu form -->

            <table class="table table-striped primary-color">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Target Url</th>
                        <th scope="col">Footer Image</th>
                        <th scope="col">action</th>
                    </tr>
                </thead>
            
            
                @if (strlen($this->search) > 2)
                <div wire:loading>
                    Searching...
                </div>
                @foreach ($this->search_result() as $item)
                <tbody>
                    <tr wire:key='{{$item->id}}'>
                        <th scope="row">{{$loop->index + 1}}</th>
                        <td class=" primary-color"> {{$item->url}} </td>
                        <td class=" primary-color"> 
                            <div class="list_product_img">
                                @if ($item->img)
                                    <img class=" img-full" src="{{route('img',$item->img)}}" alt="">
                                @endif
                            </div>
                         </td>
            
                        <td class=" primary-color">
                            <button wire:click="editFooterImage('{{$item->id}}')">Edit</button>
                            <button wire:click="deleteFooterImage('{{$item->id}}')"
                                wire:confirm='Are you sure you want to delete this ?'>Delete</button>
                        </td>
                    </tr>
                </tbody>
                @endforeach
                <tfoot>
                    <tr>
                        <td colspan="7" class=" text-center">
                            <div class="pagination">
                                {{$this->search_result()->links()}}
                            </div>
                        </td>
                    </tr>
                </tfoot>
                @else
            
                @foreach ($this->footer_images_list() as $item)
                <tbody>
                    <tr wire:key='{{$item->id}}'>
                        <th scope="row">{{$loop->index + 1}}</th>
                        <td class=" primary-color"> {{$item->url}} </td>
                        <td class=" primary-color"> 
                            <div class="list_product_img">
                                @if ($item->img)
                                    <img class=" img-full" src="{{route('img',$item->img)}}" alt="">
                                @endif
                            </div>
                        </td>
            
                        <td class=" primary-color">
                            <button wire:click="editFooterImage('{{$item->id}}')">Edit</button>
                            <button wire:click="deleteFooterImage('{{$item->id}}')"
                                wire:confirm='Are you sure you want to delete this ?'>Delete</button>
                        </td>
                    </tr>
                </tbody>
            
                @endforeach
                <tfoot>
                    <tr>
                        <td colspan="7" class=" text-center">
                            <div class="pagination">
                                {{$this->footer_images_list()->links()}}
                            </div>
                        </td>
                    </tr>
                </tfoot>
                @endif
            
            
            
            
            
            
            </table>

        </div>
    </div>
</section>