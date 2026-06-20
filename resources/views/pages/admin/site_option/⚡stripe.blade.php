<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new 
#[Layout('layouts::admin')]
class extends Component
{
    public $stripe_key, $stripe_secret;

    public function stripe_config(){
        $env_data = [
            'STRIPE_KEY' => $this->stripe_key,
            'STRIPE_SECRET' => $this->stripe_secret,
        ];

        foreach ($env_data as $key => $value) {
            $path = base_path('.env');
            if (file_exists($path)) {
                file_put_contents($path, str_replace(
                $key . '=' . env($key),
                $key . '=' . $value,
                file_get_contents($path)
                ));
            }
        }
        
        $this->dispatch("swal.alete", title: 'Success', message: "Stripe configration is Updated", icon: 'sucess');
        
        \Artisan::call('config:clear');
    }

    public function mount(){
        $this->stripe_key = env('STRIPE_KEY');
        $this->stripe_secret = env('STRIPE_SECRET');
    }
};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Stripe Setting' />
    <!-- -/page title -->

    <div class=" container">
        <div class=" row">
            <div class=" col">
    
                <div class="form-group">
                    <label class=" kodchasan-regular fs-18">Stripe Key</label>
                    <input type="text" class="form-control" wire:model.live.blur='stripe_key' placeholder="STRIPE_KEY">
                    @error('stripe_key')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class=" kodchasan-regular fs-18">Stripe Secret</label>
                    <input type="text" class="form-control" wire:model.live.blur='stripe_secret' placeholder="STRIPE_SECRET">
                    @error('stripe_secret')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>
    
            </div>
            
        </div>
    
        <div class=" row justify-content-center mt-2">
            <div class=" col-6 center-flex"> <button wire:click='stripe_config' class=" btn btn-primary">Save
                    Change</button> </div>
        </div>
    </div>

</section>