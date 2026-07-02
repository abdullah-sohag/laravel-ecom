<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\on_sale;
use Carbon\Carbon;

new 
#[Layout('layouts::admin')]
class extends Component
{
    public $status, $sale_date;

  

    public function setup(){
        $this->validate([
            'sale_date'=>'required|date',
            'status'=>'required'
        ]);
        if ($data = on_sale::first()) {
            $data->sale_date = $this->sale_date;
            $data->status = $this->status;
            $data->update();
        }else{
            on_sale::create([
                'sale_date' => $this->sale_date,
                'status' => $this->status,
            ]);
        }
        $this->dispatch("swal.msg", title: 'Success', message: "On Sale has been updated successfully", icon: 'sucess');
    }

    public function mount(){
        $data = on_sale::first();
        $this->status = $data?->status;
        $this->sale_date = $data?->sale_date;
    }
};
?>

<section>
    
    <!-- page title -->
    <livewire:utility.admin.page_title name='On Sale' />
    <!-- -/page title -->

    <div class="container">
        <div class="row">
            <div class=" col-8 col-md-6 col-lg-8">
                <div class="card">

                    <div class=" card-header">
                        <p>Sale Setting</p>
                    </div>

                    <div class=" card-body">
                        <div class="form-group mb-2">
                            <label class=" kodchasan-regular fs-18">Status</label>
                            <select class="form-control" wire:model.live.blur='status'>
                                <option>Select</option>
                                <option value="0">In Active</option>
                                <option value="1">Active</option>
                            </select>
                            
                            @error('status')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group mb-2">
                            <label class=" kodchasan-regular fs-18">Sale Date</label>
                            
                            <input type="datetime" class="form-control" wire:model.live.blur='sale_date' placeholder="YYYY-MM-DD HH:MM:SS">
                            @error('sale_date')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group mb-2">
                            <button wire:click='setup' wire:loading.attr="disabled" class="form-control btn btn-primary">
                                <span wire:loading.remove>Submit</span>
                                <span wire:loading>...</span>
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>