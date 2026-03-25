<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\coupon;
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

    public $popup = false;
    public $update = false;

    public $coupon_code, $coupon_type, $coupon_value, $cart_value, $is_active, $expiry_date, $update_id;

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
        $this->coupon_code = '';
        $this->coupon_type = '';
        $this->coupon_value = '';
        $this->cart_value = '';
        $this->expiry_date = '';
    }

    public function add_coupon(){
        $valid_check = Validator::make(
            [
                'coupon_code'=>$this->coupon_code,
                'coupon_type'=>$this->coupon_type,
                'coupon_value'=>$this->coupon_value,
                'cart_value'=>$this->cart_value,
                'expiry_date'=>$this->expiry_date,
                'is_active'=>$this->is_active,
            ],
            [
                'coupon_code'=>'required|unique:coupons',
                'coupon_type'=>'required',
                'coupon_value'=>'required',
                'cart_value'=>'required',
                'expiry_date'=>'required',
                'is_active'=>'required',
            ]
        );

        $valid_check->validate();

        $new_coupon = new coupon();
        $new_coupon->coupon_code = $this->coupon_code;
        $new_coupon->coupon_type = $this->coupon_type;
        $new_coupon->coupon_value = $this->coupon_value;
        $new_coupon->cart_value = $this->cart_value;
        $new_coupon->is_active = $this->is_active;
        $new_coupon->expiry_date = $this->expiry_date;
        $new_coupon->save();

        $this->popup = false;
        $this->refresh();
        $this->dispatch("swal.alete", title: 'Success', message: "Coupon is created successfuly", icon: 'sucess');
    }

    public function editCoupon($id){
        $this->update = true;
        $this->popup = true;
        $this->update_id = $id;

        $update_coupon = coupon::where('id',$id)->first();
        $this->coupon_code = $update_coupon->coupon_code;
        $this->coupon_type = $update_coupon->coupon_type;
        $this->coupon_value = $update_coupon->coupon_value;
        $this->cart_value = $update_coupon->cart_value;
        $this->is_active = $update_coupon->is_active;
        $this->expiry_date = $update_coupon->expiry_date;
        
    }

    public function update_coupon(){
        $valid_check = Validator::make(
            [
            'coupon_code'=>$this->coupon_code,
            'coupon_type'=>$this->coupon_type,
            'coupon_value'=>$this->coupon_value,
            'cart_value'=>$this->cart_value,
            'expiry_date'=>$this->expiry_date,
            'is_active'=>$this->is_active,
            ],
            [
            'coupon_code'=>['required',Rule::unique('coupons')->ignore($this->update_id)],
            'coupon_type'=>'required',
            'coupon_value'=>'required',
            'cart_value'=>'required',
            'expiry_date'=>'required',
            'is_active'=>'required',
            ]
        );        
        $valid_check->validate();

        $update_coupon = coupon::where('id',$this->update_id)->first();
         $update_coupon->coupon_code = $this->coupon_code;
         $update_coupon->coupon_type = $this->coupon_type;
         $update_coupon->coupon_value = $this->coupon_value;
         $update_coupon->cart_value = $this->cart_value;
         $update_coupon->expiry_date = $this->expiry_date;
         $update_coupon->is_active = $this->is_active;

         $update_coupon->update();
         $this->update = false;
        $this->popup = false;
        $this->update_id = '';
        $this->refresh();
        $this->dispatch("swal.alete", title: 'Success', message: "Coupon is updated successfuly", icon: 'sucess');

    }

    public function deleteCoupon($id){
        $update_coupon = coupon::where('id',$id)->first();
        $update_coupon->delete();
        $this->dispatch("swal.alete", title: 'Success', message: "Coupon Delete successfuly", icon: 'sucess');
    }

    #[Computed]
    public function coupon_list(){
        return coupon::paginate(6);
    }

    #[Url(history: true)]
    public $search = '';

    #[Computed]
    public function search_result(){
        if (strlen($this->search) > 2) {
            $this->resetPage();
            return coupon::where('coupon_code','like','%'.$this->search.'%')->paginate(6);
        
        }else {
            return [];
        }
    }
};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Coupon' />
    <!-- -/page title -->

    <div class="row my-2">
        <div class=" col">
    
            <div class="d-flex justify-content-between align-items-center">
                <p class=" h2">Brand <button wire:click='add' class="btn btn-primary">Add</button>
                </p>
    
                <div class=" search_input_box d-flex flex-row">
                    <input type="search" wire:model.live="search" placeholder="search"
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
                            <label class=" kodchasan-regular fs-18">Coupon Code</label>
                            <input type="text" class="form-control" wire:model.live.blur='coupon_code' placeholder="Coupon Code">
                            @error('coupon_code')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group p-2">
                            <label class=" kodchasan-regular fs-18">Coupon Type</label>
                            <select class="form-control" wire:model.live='coupon_type'>
                                <option value="">select</option>
                                <option value="percent">Percent</option>
                                <option value="flat">flat</option>
                            </select>
                            @error('coupon_type')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group p-2">
                            <label class=" kodchasan-regular fs-18">Coupon Active Status</label>
                            <select class="form-control" wire:model.live='is_active'>
                                <option value="">select</option>
                                <option value="0">Disable</option>
                                <option value="1">Enable</option>
                            </select>
                            @error('is_active')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group p-2">
                            <label class=" kodchasan-regular fs-18">Coupon Value</label>
                            <input type="number" class="form-control" wire:model.live.blur='coupon_value' placeholder="Coupon Value">
                            @error('coupon_value')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group p-2">
                            <label class=" kodchasan-regular fs-18">Cart Value</label>
                            <input type="number" class="form-control" wire:model.live.blur='cart_value' placeholder="Cart Value">
                            @error('cart_value')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group p-2">
                            <label class=" kodchasan-regular fs-18">Expiry Date</label>
                            <input type="text" class="form-control" wire:model.live.blur='expiry_date' placeholder="yyyy-mm-dd">
                            @error('expiry_date')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>
    
    
    
                        <div class="form-group">
                            <button @if ($this->update)
                                wire:click='update_coupon'
                                @else
                                wire:click='add_coupon'
                                @endif
                                class="btn btn-primary form-control"> <span>Submit</span> <span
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
                        <th scope="col">Coupon Code</th>
                        <th scope="col">Coupon Type</th>
                        <th scope="col">Coupon Value</th>
                        <th scope="col">Cart Value</th>
                        <th scope="col">Active Status</th>
                        <th scope="col">Expire Date</th>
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
                                <td class=" primary-color"> {{$item->coupon_code}} </td>
                                <td class=" primary-color"> {{$item->coupon_type}} </td>
                                <td class=" primary-color"> {{$item->coupon_value}} </td>
                                <td class=" primary-color"> {{$item->cart_value}} </td>
                                <td class=" primary-color">
                                    @if ($item->is_active)
                                        <span>Enable</span>
                                    @else
                                        <span>Disable</span>
                                    @endif
                                </td>
                                <td class=" primary-color"> {{$item->expiry_date}} </td>
                            
                                <td class=" primary-color">
                                    <button wire:click="editCoupon('{{$item->id}}')">Edit</button>
                                    <button wire:click="deleteCoupon('{{$item->id}}')"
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
            
                    @foreach ($this->coupon_list() as $item)
                    <tbody>
                        <tr wire:key='{{$item->id}}'>
                            <th scope="row">{{$loop->index + 1}}</th>
                            <td class=" primary-color"> {{$item->coupon_code}} </td>
                            <td class=" primary-color"> {{$item->coupon_type}} </td>
                            <td class=" primary-color"> {{$item->coupon_value}} </td>
                            <td class=" primary-color"> {{$item->cart_value}} </td>
                            <td class=" primary-color">
                                @if ($item->is_active)
                                <span>Enable</span>
                                @else
                                <span>Disable</span>
                                @endif
                            </td>
                            <td class=" primary-color"> {{$item->expiry_date}} </td>
                            
                            <td class=" primary-color">
                                <button wire:click="editCoupon('{{$item->id}}')">Edit</button>
                                <button wire:click="deleteCoupon('{{$item->id}}')"
                                    wire:confirm='Are you sure you want to delete this ?'>Delete</button>
                            </td>
                        </tr>
                    </tbody>

                    @endforeach
                    <tfoot>
                        <tr>
                            <td colspan="7" class=" text-center">
                                <div class="pagination">
                                    {{$this->coupon_list()->links()}}
                                </div>
                            </td>
                        </tr>
                    </tfoot>
                    @endif
            
            
            
            
            
            
            </table>
    
        </div>
    </div>

</section>