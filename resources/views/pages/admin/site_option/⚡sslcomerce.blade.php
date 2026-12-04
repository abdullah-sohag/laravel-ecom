<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;

new 
#[Layout('layouts::admin')]
class extends Component
{
   
    public $SSLC_SANDBOX;
    public $SSLC_STORE_ID;
    public $SSLC_STORE_PASSWORD;
    public $SSLC_STORE_CURRENCY;

    protected $rules = [
        'SSLC_SANDBOX'=> ['string', 'regex:/^\S*$/u'],
        'SSLC_STORE_ID'=> ['string', 'regex:/^\S*$/u'],
        'SSLC_STORE_PASSWORD'=> ['string', 'regex:/^\S*$/u'],
        'SSLC_STORE_CURRENCY'=> ['string', 'regex:/^\S*$/u']
    ];

    protected $messages = [
        'SSLC_SANDBOX.regex' => 'space is not allow',
        'SSLC_STORE_ID.regex' => 'space is not allow',
        'SSLC_STORE_PASSWORD.regex' => 'space is not allow',
        'SSLC_STORE_CURRENCY.regex' => 'space is not allow',
        ];

    public function ssl_config(){
        $this->validate();
        $env_data = [
            'SSLC_SANDBOX' => $this->SSLC_SANDBOX,
            'SSLC_STORE_ID' => $this->SSLC_STORE_ID,
            'SSLC_STORE_PASSWORD' => $this->SSLC_STORE_PASSWORD,
            'SSLC_STORE_CURRENCY' => $this->SSLC_STORE_CURRENCY,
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
        
        $this->dispatch("swal.msg", title: 'Success', message: "ssl configration has been Updated", icon: 'sucess');
        
        \Artisan::call('config:clear');

    }
    public function mount(){
        $this->SSLC_SANDBOX = env('SSLC_SANDBOX');
        $this->SSLC_STORE_ID = env('SSLC_STORE_ID');
        $this->SSLC_STORE_PASSWORD = env('SSLC_STORE_PASSWORD');
        $this->SSLC_STORE_CURRENCY = env('SSLC_STORE_CURRENCY');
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
                    <label class=" kodchasan-regular fs-18">SSLC_SANDBOX</label>
                    <input type="text" class="form-control" wire:model.live.blur='SSLC_SANDBOX' placeholder="SSLC_SANDBOX">
                    @error('SSLC_SANDBOX')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class=" kodchasan-regular fs-18">SSLC_STORE_ID</label>
                    <input type="text" class="form-control" wire:model.live.blur='SSLC_STORE_ID'
                        placeholder="SSLC_STORE_ID">
                    @error('SSLC_STORE_ID')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>
                <div class="form-group">
                    <label class=" kodchasan-regular fs-18">SSLC_STORE_PASSWORD</label>
                    <input type="text" class="form-control" wire:model.live.blur='SSLC_STORE_PASSWORD'
                        placeholder="SSLC_STORE_PASSWORD">
                    @error('SSLC_STORE_PASSWORD')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>
                <div class="form-group">
                    <label class=" kodchasan-regular fs-18">SSLC_STORE_CURRENCY</label>
                    <input type="text" class="form-control" wire:model.live.blur='SSLC_STORE_CURRENCY'
                        placeholder="SSLC_STORE_CURRENCY">
                    @error('SSLC_STORE_CURRENCY')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

            </div>

        </div>

        <div class=" row justify-content-center mt-2">
            <div class=" col-6 center-flex"> 
                <button wire:loading.attr="disabled" wire:click='ssl_config' class=" btn btn-primary">
                    <span wire:loading.remove>Save Change</span>
                    <span wire:loading>...</span>
                </button> 
                </div>
        </div>
    </div>

</section>