<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\classproduct;

new 
#[Layout('layouts::admin')]
class extends Component
{
    
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';
    public $popup = false;
    public $update_id, $name;
    #[Url(history: true)]
    public $search = '';

    public function refresh(){
        $this->name = '';
    }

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

    public function add_class(){
        $valid_check = Validator::make(
        [
        'name'=>$this->name,
        ],
        [
        'name'=>'required|unique:classproducts',
        ]
        );
        
        $valid_check->validate();
        
        $new_coupon = new classproduct();
        $new_coupon->name = $this->name;
        $new_coupon->save();
        
        $this->popup = false;
        $this->refresh();
        $this->dispatch("swal.msg", title: 'Success', message: "class has been created successfully", icon: 'sucess');
    }

    public function editclass($id){
        $this->popup = true;
        $this->update_id = $id;
        
        $update_class = classproduct::where('id',$id)->first();
        $this->name = $update_class->name;
    
    }

    public function update_class(){
        $valid_check = Validator::make(
            [
                'name'=>$this->name,
            ],
            [
                'name'=>['required',Rule::unique('classproducts')->ignore($this->update_id)],
            ]
        );
        $valid_check->validate();
        
        $update_class = classproduct::where('id',$this->update_id)->first();
        $update_class->name = $this->name;
        
        $update_class->update();    
        $this->popup = false;
        $this->update_id = '';
        $this->refresh();
        $this->dispatch("swal.msg", title: 'Success', message: "Class has been updated successfully", icon: 'sucess');
    
    }

    public function deleteClass($id){
        $class = classproduct::where('id',$id)->first();
        $class->delete();
        $this->dispatch("swal.msg", title: 'Success', message: "Class has been Delete successfully", icon: 'sucess');
    }

    #[Computed]
    public function class_list(){
    return classproduct::when($this->search,function($q){
        $q->where('name','like','%'.$this->search.'%');
    })
        ->paginate(6);
    }

};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Class' />
    <!-- -/page title -->

    <div class="row my-2">

        <div class=" col">

            <div class="d-flex justify-content-between align-items-center">
                <p class=" h2">Class <button wire:click='add' class="btn btn-primary">Add</button>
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
                            <label class=" kodchasan-regular fs-18">Class Name</label>
                            <input type="text" class="form-control" wire:model.live.blur='name' placeholder="Class name">
                            @error('name')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>
            
            
            
                        <div class="form-group">
                            <button @if ($this->update_id)
                                wire:click='update_class'
                                @else
                                wire:click='add_class'
                                @endif
                                wire:loading.attr="disabled"
                                class="btn btn-primary form-control"
                                > 
                                <span wire:loading.remove>Submit</span> 
                                <span wire:loading>....</span>
                            </button>
                        </div>
            
                    </div>
                </div>
            </div>
            <!-- -/ poppu form -->


            <table class="table table-striped primary-color">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Name</th>
                        <th scope="col">action</th>
                    </tr>
                </thead>
            
            
            
            
                @foreach ($this->class_list() as $item)
                <tbody>
                    <tr wire:key='{{$item->id}}'>
                        <th scope="row">{{$loop->index + 1}}</th>
                        <td class=" primary-color"> {{$item->name}} </td>
            
                        <td class=" primary-color">
                            <button wire:click="editclass('{{$item->id}}')">Edit</button>
                            <button wire:click="deleteClass('{{$item->id}}')"
                                wire:confirm='Are you sure you want to delete this ?'>Delete</button>
                        </td>
                    </tr>
                </tbody>
                @endforeach
                <tfoot>
                    <tr>
                        <td colspan="7" class=" text-center">
                            <div class="pagination">
                                {{$this->class_list()->links()}}
                            </div>
                        </td>
                    </tr>
                </tfoot>
            
            
            
            
            
            
            
            </table>

        </div>

    </div>

</section>