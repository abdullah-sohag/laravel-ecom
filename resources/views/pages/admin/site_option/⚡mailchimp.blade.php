<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new 
#[Layout('layouts::admin')]
class extends Component
{
    public $api_key, $list_id;

    protected $rules = [
        'api_key'=> ['string', 'regex:/^\S*$/u'],
        'list_id'=> ['string', 'regex:/^\S*$/u']
    ];

    protected $messages = [
        'api_key.regex' => 'space is not allow',
        'list_id.regex' => 'space is not allow',
        ];

    public function mailchimp_config(){
        $this->validate();
        $env_data = [
            'MAILCHIMP_API_KEY' => $this->api_key,
            'MAILCHIMP_LIST_ID' => $this->list_id,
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
        
        $this->dispatch("swal.msg", title: 'Success', message: "Stripe configration has been Updated Successfully", icon: 'sucess');
        
        \Artisan::call('config:clear');
    }

    public function mount(){
        $this->api_key = env('MAILCHIMP_API_KEY');
        $this->list_id = env('MAILCHIMP_LIST_ID');
    }
};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Mailchimp Setting' />
    <!-- -/page title -->

    <div class=" container">
        <div class=" row">
            <div class=" col">

                <div class="form-group">
                    <label class=" kodchasan-regular fs-18">Mailchimp Api Key</label>
                    <input type="text" class="form-control" wire:model.live.blur='api_key' placeholder="MAILCHIMP_API_KEY">
                    @error('api_key')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class=" kodchasan-regular fs-18">Mailchimp List Id</label>
                    <input type="text" class="form-control" wire:model.live.blur='list_id'
                        placeholder="MAILCHIMP_LIST_ID">
                    @error('list_id')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

            </div>

        </div>

        <div class=" row justify-content-center mt-2">
            <div class=" col-6 center-flex"> 
                <button wire:loading.attr="disabled" wire:click='mailchimp_config' class=" btn btn-primary">
                    <span wire:loading.remove>Save Change</span>
                    <span wire:loading>...</span>
            </button> 
                </div>
        </div>
    </div>

</section>