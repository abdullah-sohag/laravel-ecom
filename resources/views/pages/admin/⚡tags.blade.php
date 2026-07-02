<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Url;
use App\Models\tag;

new 
#[Layout('layouts::admin')]
class extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    public $popup = false;
    public $update = false;
    #[Url(history: true)]
    public $search = '';

    public $update_id, $name;

    public function add(){
        $this->popup = true;
        $this->update = false;        
        $this->name = '';
        $this->update_id = '';
    }

    public function close(){
        $this->popup = false;
        $this->name = '';
        $this->update_id = '';
    }

    public function add_tag(){
        $valid_check = Validator::make(
            [
                'name'=>$this->name,
            ],
            [
                'name'=>'required|unique:tags',
            ]
        );
        
        $valid_check->validate();
        
        $new_tag = new tag();
        $new_tag->name = $this->name;
        $new_tag->save();
        $this->name = '';
        $this->popup = false;
        $this->dispatch("swal.msg", title: 'Success', message: "Tag has been created successfuly", icon: 'sucess');
    }

    public function editTag($id){
        $this->update = true;
        $this->popup = true;
        $this->update_id = $id;
        
        $update_tag = tag::where('id',$id)->first();
        $this->name = $update_tag->name;
    }

    public function update_tag(){
        $valid_check = Validator::make(
            [
                'name'=>$this->name,
            ],
            [
                'name'=>['required',Rule::unique('tags')->ignore($this->update_id)],
            ]
        );
        $valid_check->validate();
    
        $update_tag = tag::where('id',$this->update_id)->first();
        $update_tag->name = $this->name;
        $update_tag->update();

        $this->update = false;
        $this->popup = false;
        $this->update_id = '';
        $this->name = '';
        $this->dispatch("swal.msg", title: 'Success', message: "Tag has been updated successfuly", icon: 'sucess');
    
    }

    public function deleteTag($id){
        $tag = tag::where('id',$id)->first();
        $tag->delete();
        $this->dispatch("swal.msg", title: 'Success', message: "Tag has been Delete successfuly", icon: 'sucess');
    }

    #[Computed]
    public function tag_list(){
        return tag::when($this->search,function($q){
            $q->where('name','like','%'.$this->search.'%');
        })
        ->paginate(6);
    }

};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Tags' />
    <!-- -/page title -->

    <div class="row my-2">
        <div class=" col">
    
            <div class="d-flex justify-content-between align-items-center">
                <p class=" h2">Tag <button wire:click='add' class="btn btn-primary">Add</button>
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
                            <label class=" kodchasan-regular fs-18">Tag name</label>
                            <input type="text" class="form-control" wire:model.live.blur='name'
                                placeholder="Coupon Code">
                            @error('name')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>
    
                        
    
                        <div class="form-group">
                            <button wire:loading.attr="disabled" @if ($this->update)
                                wire:click='update_tag'
                                @else
                                wire:click='add_tag'
                                @endif
                                class="btn btn-primary form-control"> <span wire:loading.remove>Submit</span> <span
                                    wire:loading>....</span></button>
                        </div>
    
                    </div>
                </div>
            </div>
            <!-- -/ poppu form -->
    
            <table class="table table-striped primary-color">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Tags</th>
                        <th scope="col">action</th>
                    </tr>
                </thead>
    
    
    
    
                @foreach ($this->tag_list() as $item)
                <tbody>
                    <tr wire:key='{{$item->id}}'>
                        <th scope="row">{{$loop->index + 1}}</th>
                        <td class=" primary-color"> {{$item->name}} </td>
                        <td class=" primary-color">
                            <button wire:click="editTag('{{$item->id}}')">Edit</button>
                            <button wire:click="deleteTag('{{$item->id}}')"
                                wire:confirm='Are you sure you want to delete this ?'>Delete</button>
                        </td>
                    </tr>
                </tbody>
                @endforeach
                <tfoot>
                    <tr>
                        <td colspan="7" class=" text-center">
                            <div class="pagination">
                                {{$this->tag_list()->links()}}
                            </div>
                        </td>
                    </tr>
                </tfoot>
    
    
    
    
    
    
    
            </table>
    
        </div>
    </div>

</section>