<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Url;
use Livewire\Attributes\Computed;
use App\Models\f_shipping_methods;
use App\Models\w_shipping_methods;
use App\Models\service_country;
use App\Models\service_country_state;

new
#[Layout('layouts::admin')]
class extends Component
{
    public $target_state, $target_country;
    public $f_class_shipping, $state_id, $update_f_id, $charge, $cart_amount, $qty, $is_weight_class;

    public function refresh(){
        $this->reset([
            'charge',
            'cart_amount',
            'qty',
            'is_weight_class',
            'update_f_id',
        ]);
    }

    public function add(){
            $valid_check = Validator::make(
                [
                'charge'=>$this->charge,
                'cart_amount'=>$this->cart_amount,
                'qty'=>$this->qty,
                'is_weight_class'=>$this->is_weight_class,
                ],[
                'charge'=>'required|numeric',
                'cart_amount'=>'required|numeric',
                'qty'=>'required|numeric',
                'is_weight_class'=>'required'
                ]
            );

            if ($this->cart_amount > 0 && $this->charge <= 0) {
                $this->dispatch("swal.msg", title: 'Info', message: "Add shipping charge to applay under the cart amount shipping cost", icon: 'info');
                return;
            }

        $valid_check->validate();
        $newFShipping = new f_shipping_methods();
        $newFShipping->charge = $this->charge;
        $newFShipping->cart_amount = $this->cart_amount;
        $newFShipping->qty = $this->qty;
        $newFShipping->is_weight_class = $this->is_weight_class;
        $newFShipping->state_id = $this->state_id;
        
        $newFShipping->save();

        $this->refresh();
        $this->f_shipping();
        $this->dispatch("swal.msg", title: 'Success', message: "free and flate method has been Added successfully", icon: 'sucess');
    }

    public function edit(){
        $updateShippingF = f_shipping_methods::where('state_id',$this->state_id)?->first();
        $this->update_f_id = 1;
        
        $this->charge = $updateShippingF->charge;
        $this->cart_amount = $updateShippingF->cart_amount;
        $this->qty = $updateShippingF->qty;
        $this->is_weight_class = $updateShippingF->is_weight_class;
    }

    public function update(){
        $valid_check = Validator::make(
        [
        'charge'=>$this->charge,
        'cart_amount'=>$this->cart_amount,
        'qty'=>$this->qty,
        'is_weight_class'=>$this->is_weight_class,
        ],[
        'charge'=>'required|numeric',
        'cart_amount'=>'required|numeric',
        'qty'=>'required|numeric',
        'is_weight_class'=>'required'
        ]
        );
        
        if ($this->cart_amount > 0 && $this->charge <= 0) { $this->dispatch("swal.msg", title: 'Info', message: "Add shipping
            charge to applay under the cart amount shipping cost", icon: 'info');
            return;
            }
        
        $valid_check->validate();

        $updateShippingF = f_shipping_methods::where('state_id',$this->state_id)?->first();

        $updateShippingF->charge = $this->charge;
        $updateShippingF->cart_amount = $this->cart_amount;
        $updateShippingF->qty = $this->qty;
        $updateShippingF->is_weight_class = $this->is_weight_class;
        $updateShippingF->update();

        $this->refresh();
        $this->f_shipping();
        $this->dispatch("swal.msg", title: 'Success', message: "free and flate method has been Added successfully", icon: 'sucess');
    }

    
    public function f_shipping(){
        $this->f_class_shipping = f_shipping_methods::where('state_id',$this->state_id)?->first();
    }

    public $update_w_id, $weight, $charge_w;

    public function refreshW(){
        $this->reset([        
        'update_w_id',
        'weight',
        'charge_w',
        ]);
    }

    public function add_w(){
        
        $valid_check = Validator::make(
            [
                'weight'=>$this->weight,
                'charge_w'=>$this->charge_w,
            ],[
                'weight'=>'required|numeric',
                'charge_w'=>'required|numeric',
            ]
        );

        $valid_check->validate();

        $newWShipping = new w_shipping_methods();
        $newWShipping->state_id = $this->state_id;
        $newWShipping->weight = $this->weight;
        $newWShipping->charge = $this->charge_w;
        $newWShipping->save();

        $this->refreshW();
        $this->dispatch("swal.msg", title: 'Success', message: "shipping class has been Added successfully", icon: 'sucess');
    }

    public function edit_class($id){
        $this->update_w_id = $id;
        $edit_class = w_shipping_methods::where('id',$id)->first();
        $this->weight = $edit_class->weight;
        $this->charge_w = $edit_class->charge;
    }

    public function update_w(){
        $valid_check = Validator::make(
        [
        'weight'=>$this->weight,
        'charge_w'=>$this->charge_w,
        ],[
        'weight'=>'required|numeric',
        'charge_w'=>'required|numeric',
        ]
        );
        
        $valid_check->validate();

        $update_class = w_shipping_methods::where('id',$this->update_w_id)->first();
        $update_class->weight = $this->weight;
        $update_class->charge = $this->charge_w;
        $update_class->update();

        $this->refreshW();
        $this->dispatch("swal.msg", title: 'Success', message: "shipping class has been updated successfully", icon: 'sucess');
    }

    public function delete_class($id){
        $delete_class = w_shipping_methods::where('id',$id)->first();
        $delete_class->delete();
        $this->dispatch("swal.msg", title: 'Success', message: "Shipping class has been Deleted successfuly", icon: 'sucess');
    }

    public function shippingClass(){
        return w_shipping_methods::where('state_id',$this->state_id)->get();
    }

    public function mount($id){
        $this->state_id = $id;
        $this->f_shipping();

        $this->target_state = service_country_state::where('id',$id)->first();
    }
};
?>

<section>

    <!-- page title -->
    <livewire:utility.admin.page_title name="Shipping Methods - {{$this->target_state->state}}" />
    <!-- -/page title -->

    <div class="row my-2">
        <div>

            <div class="d-flex justify-content-between align-items-center">
                <div>

                    <p class=" h2">Add shipping method
                        @if ($this->update_f_id)
                        <button class="btn btn-primary fs-17" wire:click='refresh'>Cancal</button>
                        @endif
                    </p>

                    @if (!$this->f_class_shipping || $this->update_f_id)                        
                        <div class=" d-flex gap-1">
                            <div>
                                <input wire:model.live.blur='charge' class="w-100 p-2 fs-16 kodchasan-regular" type="text"
                                    placeholder="Shipping charge">
                                @error('charge')
                                <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                @enderror
                            </div>

                            <div>
                                <input wire:model.live.blur='cart_amount' class="w-100 p-2 fs-16 kodchasan-regular" type="text"
                                    placeholder="Cart amount">
                                @error('cart_amount')
                                <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                @enderror
                            </div>

                            
                
                            <div>
                                
                                <select class="w-100 p-2 fs-16 kodchasan-regular" wire:model.live='qty'>
                                    <option>Flat rate status</option>
                                    <option value="0">Flat rate</option>
                                    <option value="1">As per Quantity</option>
                                </select>
                                @error('qty')
                                <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                @enderror
                            </div>

                            <div>
                                
                                <select class="w-100 p-2 fs-16 kodchasan-regular" wire:model.live='is_weight_class'>
                                    <option>Select shipping class</option>
                                    <option value="0">Disable shipping class</option>
                                    <option value="1">Enable shipping class</option>
                                </select>
                                @error('is_weight_class')
                                <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                @enderror
                            </div>

                            @if ($this->update_f_id)
                                <button wire:click='update' class="btn btn-primary">Update</button>
                            @else
                                <button wire:click='add' class="btn btn-primary">Add</button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            @if ($this->f_class_shipping)                
                <table class="table table-striped primary-color">
                    <thead>
                        <tr>
                            <th>Charge</th>
                            <th>Minimum cart amount</th>
                            <th>quantity status</th>
                            <th>Shipping class status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                
                    <tbody>
                        <tr>
                            <td>{{$this->f_class_shipping?->charge}}</td>
                            <td>{{$this->f_class_shipping?->cart_amount}}</td>
                            <td>
                                @if ($this->f_class_shipping?->qty)
                                <span>As per Quantity</span>
                                @else
                                <span>Flat rate</span>
                                @endif
                            </td>
                            <td>
                                @if ($this->f_class_shipping?->is_weight_class)
                                <span>shipping class</span>
                                @else
                                <span>no class</span>
                                @endif
                            </td>
                
                            <td>
                                <button wire:click='edit'>Edit</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            @endif

        </div>
    </div>


    @if ($this->f_class_shipping?->is_weight_class)        
        <div class="row my-2">
            <div>

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class=" h2">Add shipping Class
                            @if ($this->update_w_id)
                            <button class="btn btn-primary fs-17" wire:click='refreshW'>Cancal</button>
                            @endif
                        </p>

                        <div class=" d-flex gap-1">

                            <div>
                                <input wire:model.live.blur='weight' class="w-100 p-2 fs-16 kodchasan-regular" type="text"
                                    placeholder="Shipping weight (kg)">
                                @error('weight')
                                <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                @enderror
                            </div>

                            <div>
                                <input wire:model.live.blur='charge_w' class="w-100 p-2 fs-16 kodchasan-regular" type="text"
                                    placeholder="Shipping charge_w">
                                @error('charge_w')
                                <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                                @enderror
                            </div>

                            @if ($this->update_w_id)
                                <button wire:click='update_w' class="btn btn-primary">Update</button>
                            @else
                                <button wire:click='add_w' class="btn btn-primary">Add clas</button>
                            @endif

                        </div>

                    </div>
                    
                </div>

                <table class="table table-striped primary-color">
                    <thead>
                        <tr>
                            <th>Weight (kg)</th>
                            <th>Charge</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($this->shippingClass() as $item)
                        <tr>
                            <td>{{$item->weight}}</td>
                            <td>{{$item->charge}}</td>
                            <td>
                                <button wire:click='edit_class({{$item->id}})'>Edit</button>
                                <button wire:confirm='Are you sure you want to delete this ?' wire:click='delete_class({{$item->id}})'>Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    @endif

</section>