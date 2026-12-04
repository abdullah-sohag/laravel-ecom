<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new 
#[Layout('layouts::admin')]
class extends Component
{
    public $app_id, $api_key, $safari_web_id;

    protected $rules = [
        'app_id'=> ['string', 'regex:/^\S*$/u'],
        'api_key'=> ['string', 'regex:/^\S*$/u'],
        'safari_web_id'=> ['string', 'regex:/^\S*$/u']
    ];

    protected $messages = [
        'app_id.regex' => 'space is not allow',
        'api_key.regex' => 'space is not allow',
        'safari_web_id.regex' => 'space is not allow',
        ];

    public function onesignal_config(){
        $this->validate();
        $env_data = [
            'ONESIGNAL_APP_ID' => $this->app_id,
            'ONESIGNAL_REST_API_KEY' => $this->api_key,
            'ONESIGNAL_SAFARI_WEB_ID' => $this->safari_web_id,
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
        
        $this->dispatch("swal.msg", title: 'Success', message: "One Signal configration has been Updated Successfully", icon: 'sucess');
        
        \Artisan::call('config:clear');
    }

    public function mount(){
        $this->app_id = env('ONESIGNAL_APP_ID');
        $this->api_key = env('ONESIGNAL_REST_API_KEY');
        $this->safari_web_id = env('ONESIGNAL_SAFARI_WEB_ID');
    }

};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Onesignal Settings' />
    <!-- -/page title -->


    <div class=" container">
        <div class=" row">
            <div class=" col">

                <div class="form-group">
                    <label class=" kodchasan-regular fs-18">One Signal App Id</label>
                    <input type="text" class="form-control" wire:model.live.blur='app_id' placeholder="ONESIGNAL_APP_ID">
                    @error('app_id')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class=" kodchasan-regular fs-18">One Signal Rest Api Key</label>
                    <input type="text" class="form-control" wire:model.live.blur='api_key'
                        placeholder="ONESIGNAL_REST_API_KEY">
                    @error('api_key')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class=" kodchasan-regular fs-18">One Signal Safari Web Id</label>
                    <input type="text" class="form-control" wire:model.live.blur='safari_web_id'
                        placeholder="ONESIGNAL_SAFARI_WEB_ID">
                    @error('safari_web_id')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

            </div>

        </div>

        <div class=" row justify-content-center mt-2">
            <div class=" col-6 center-flex"> 
                <button wire:loading.attr="disabled" wire:click='onesignal_config' class=" btn btn-primary">
                    <span wire:loading.remove>Save Change</span>
                    <span wire:loading>...</span>
            </button> 
                </div>
        </div>
    </div>

</section>