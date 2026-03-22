<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Url;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use Livewire\Attributes\Validate;
use App\Models\service_country;

new
#[Layout('layouts::admin')]
class extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    #[Validate('required|unique:service_countries')]
    public $country_name;
    #[Validate('required')]
    public $status;

    public $update_id = '';
    
    public function refresh(){
        $this->reset([
            'country_name',
            'status',
            'update_id',
        ]);
    }

    public function add(){
        $this->validate();
        $newCountry = new service_country();
        $newCountry->country_name = $this->country_name;
        $newCountry->status = $this->status;
        $newCountry->save();

        $this->refresh();
        $this->dispatch("swal.alete", title: 'Success', message: "Country is Added", icon: 'sucess');
    }

    public function edit($id){
        $this->update_id = $id;
        $edit_country = service_country::where('id',$id)->first();
        $this->country_name = $edit_country->country_name;
        $this->status = $edit_country->status;
    }

    public function update(){
        $valid_check = Validator::make(
            [
                'country_name'=>$this->country_name,
                'status'=>$this->status,
            ],[
                'country_name'=>['required',Rule::unique('service_countries')->ignore($this->update_id)],
                'status'=>'required'
            ]
        );
        $valid_check->validate();
        $update_country = service_country::where('id',$this->update_id)->first();

        $update_country->country_name = $this->country_name;
        $update_country->status = $this->status;
        $update_country->update();
        $this->refresh();
        $this->dispatch("swal.alete", title: 'Success', message: "Country is updated", icon: 'sucess');
    }

    public function delete($id){
        $delete_cuntry = service_country::where('id',$id)->first();
        $delete_cuntry->delete();
        $this->dispatch("swal.alete", title: 'Success', message: "Country Delete successfuly", icon: 'sucess');
    }

    public function CountryList(){
        return service_country::paginate(6);
    }

    #[Url(history: true)]
    public $search = '';
    
    #[Computed]
    public function search_result(){
        if (strlen($this->search) > 2) {
            $this->resetPage();
            return service_country::where('country_name','like','%'.$this->search.'%')->paginate(6);
        
        }else {
            return [];
        }
    }
};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Service Area' />
    <!-- -/page title -->

    <div class="row my-2">
        <div>

            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class=" h2">Country Name 
                        @if ($this->update_id)                            
                            <button class="btn btn-primary fs-17" wire:click='refresh'>Cancal</button>
                        @endif
                    </p>
                    <div class=" d-flex gap-1">
                        <div>
                            <input wire:model.live.blur='country_name' class="w-100 p-2 fs-16 kodchasan-regular" type="text" placeholder="Country Name">
                            @error('country_name')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div>
                            <select class="w-100 p-2 fs-16 kodchasan-regular" wire:model.live='status'>
                                <option>Select</option>
                                <option value="0">Disable</option>
                                <option value="1">Enable</option>
                            </select>
                            @error('status')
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
                    <input type="search" wire:model.live="search" placeholder="search" class="w-100 p-2 fs-16 kodchasan-regular">
            
                </div>
            
            </div>

            <table class="table table-striped primary-color">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Country Name</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                @if (strlen($this->search) > 2)
                    <tbody>
                        @foreach ($this->search_result() as $item)
                    
                        <tr wire:key='{{$item->id}}'>
                            <td>{{$loop->index + 1}}</td>
                            <td><a class=" un-link" href="{{route('service.area.state',$item->id)}}">{{$item->country_name}}</a></td>
                    
                            <td>
                                @if ($item->status)
                                <span>Active</span>
                                @else
                                <span>Deactive</span>
                                @endif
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
                                    {{$this->search_result()->links()}}
                                </div>
                            </td>
                        </tr>
                    </tfoot>
                @else                    
                    <tbody>
                        @foreach ($this->CountryList() as $item)
                            
                        <tr wire:key='{{$item->id}}'>
                            <td>{{$loop->index + 1}}</td>
                            <td><a class=" un-link" href="{{route('service.area.state',$item->id)}}">{{$item->country_name}}</a></td>

                            <td>
                                @if ($item->status)
                                    <span>Active</span>
                                @else
                                    <span>Deactive</span>
                                @endif
                            </td>

                            <td>
                                <button wire:click="edit({{$item->id}})">Edit</button>
                                <button wire:confirm='Are you sure you want to delete this ?' wire:click='delete({{$item->id}})'>Delate</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <td colspan="4" class=" text-center">
                                <div class="pagination">
                                    {{$this->CountryList()->links()}}
                                </div>
                            </td>
                        </tr>
                    </tfoot>

                @endif
                
            </table>

        </div>
    </div>

</section>