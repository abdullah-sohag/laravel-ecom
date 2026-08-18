<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\service_country_state;
use App\Models\service_country;
use Livewire\Attributes\Url;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new
#[Layout('layouts::admin')] 
class extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    public $country_name,$service_country_id,$update_id,$state,$status,$cod,$payShipping;

    #[Url(history: true)]
    public $search = '';

    public function refresh(){
        $this->reset([
            'state',
            'status',
            'cod',
            'update_id',
            'payShipping',
        ]);
    }

    public function add(){
            $valid_check = Validator::make(
                [
                'state'=>$this->state,
                'status'=>$this->status,
                'cod'=>$this->cod,
                'payShipping'=>$this->payShipping,
                ],[
                'state'=>'required|unique:service_country_states',
                'status'=>'required',
                'cod'=>'required',
                'payShipping'=>'required',
                ]
            );

        $valid_check->validate();
        $newState = new service_country_state();
        $newState->state = $this->state;
        $newState->status = $this->status;
        $newState->cod = $this->cod;
        $newState->payShipping = $this->payShipping;
        $newState->service_country_id = $this->service_country_id;
        $newState->save();

        $this->refresh();
        $this->dispatch("swal.msg", title: 'Success', message: "State has been created successfully", icon: 'sucess');
    }

    public function edit($id){
        $this->update_id = $id;
        $edit_state = service_country_state::where('id',$id)->first();
        $this->state = $edit_state->state;
        $this->cod = $edit_state->cod;
        $this->payShipping = $edit_state->payShipping;
        $this->status = $edit_state->status;
        
    }

    public function update(){
        $valid_check = Validator::make(
            [
                'state'=>$this->state,
                'status'=>$this->status,
                'cod'=>$this->cod,
                'payShipping'=>$this->payShipping,
            ],[
                'state'=>['required',Rule::unique('service_country_states')->ignore($this->update_id)],
                'status'=>'required',
                'cod'=>'required',
                'payShipping'=>'required',
            ]
        );
        $valid_check->validate();

        $update_state = service_country_state::where('id',$this->update_id)->first();
        
        $update_state->state = $this->state;
        $update_state->status = $this->status;
        $update_state->cod = $this->cod;
        $update_state->payShipping = $this->payShipping;
        $update_state->update();
        $this->refresh();
        $this->dispatch("swal.msg", title: 'Success', message: "State has been updated successfully", icon: 'sucess');
    }

    public function delete($id){
        $delete_state = service_country_state::where('id',$id)->first();
        $delete_state->delete();
        $this->dispatch("swal.msg", title: 'Success', message: "State has been Delete successfully", icon: 'sucess');
    }

    public function StateList(){
        return service_country_state::where('service_country_id',$this->service_country_id)
        ->when($this->search,function($q){
            $q->where('state','like','%'.$this->search.'%');
        })
        ->paginate(6);
    }


    public function mount($id){
        $this->service_country_id = $id;
        $this->country_name = service_country::where('id',$id)->first()->country_name;
    }
};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name="{{$this->country_name}} - States" />
    <!-- -/page title -->

    <div class="row my-2">
        <div>

            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class=" h2">State Name
                        @if ($this->update_id)
                        <button class="btn btn-primary fs-17" wire:click='refresh'>Cancal</button>
                        @endif
                    </p>
                    <div class=" d-flex gap-1">
                        <div>
                            <input wire:model.live.blur='state' class="w-100 p-2 fs-16 kodchasan-regular" type="text"
                                placeholder="State Name">
                            @error('state')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>
            
                        <div>
                            <select class="w-100 p-2 fs-16 kodchasan-regular" wire:model.live='status'>
                                <option>Status</option>
                                <option value="1">Enable</option>
                                <option value="0">Disable</option>
                            </select>
                            @error('status')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div>
                            <select class="w-100 p-2 fs-16 kodchasan-regular" wire:model.live='cod'>
                                <option>COD</option>
                                <option value="1">Enable</option>
                                <option value="0">Disable</option>
                            </select>
                            @error('cod')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>


                        <div>
                            <select class="w-100 p-2 fs-16 kodchasan-regular" wire:model.live='payShipping'>
                                <option>payShipping</option>
                                <option value="1">Enable</option>
                                <option value="0">Disable</option>
                            </select>
                            @error('payShipping')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>


                        @if ($this->update_id)
                        <button wire:click='update' class="btn btn-primary">Update</button>
                        @else
                        <button wire:click='add' class="btn btn-primary">Add</button>
                        @endif
                    </div>
                </div>
            
                <div class=" search_input_box d-flex flex-row">
                    <input type="search" wire:model.live.debounce.700ms="search" placeholder="search" class="w-100 p-2 fs-16 kodchasan-regular">
            
                </div>
            
            </div>


            <table class="table table-striped primary-color">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>State Name</th>
                        <th>Status</th>
                        <th>COD</th>
                        <th>payShipping</th>
                        <th>Add Shippings</th>
                        <th>Action</th>
                    </tr>
                </thead>
            
                
                <tbody>
                    @foreach ($this->StateList() as $item)
            
                    <tr wire:key='{{$item->id}}'>
                        <td>{{$loop->index + 1}}</td>
                        <td>{{$item->state}}</td>
            
                        <td>
                            @if ($item->status)
                            <span>Active</span>
                            @else
                            <span>Deactive</span>
                            @endif
                        </td>
                        <td>
                            @if ($item->cod)
                            <span>Active</span>
                            @else
                            <span>Deactive</span>
                            @endif
                        </td>

                        <td>
                            @if ($item->payShipping)
                            <span>Active</span>
                            @else
                            <span>Deactive</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{route('shippings',$item->id)}}">Add Methods</a>
                        </td>
            
                        <td>
                            <button wire:click="edit({{$item->id}})">Edit</button>
                            <button wire:confirm='Are you sure you want to delete this ?'
                                wire:click='delete({{$item->id}})'>Delate</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            
                <tfoot>
                    <tr>
                        <td colspan="4" class=" text-center">
                            <div class="pagination">
                                {{$this->StateList()->links()}}
                            </div>
                        </td>
                    </tr>
                </tfoot>
            
                
            
            </table>

        </div>
    </div>

</section>