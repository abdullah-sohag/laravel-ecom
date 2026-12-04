<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new
#[Layout('layouts::admin')]
class extends Component
{
    public $MAIL_MAILER,$MAIL_HOST,$MAIL_PORT,$MAIL_USERNAME,$MAIL_PASSWORD,$MAIL_FROM_ADDRESS;

    protected $rules = [
        'MAIL_MAILER'=> ['string', 'regex:/^\S*$/u'],
        'MAIL_HOST'=> ['string', 'regex:/^\S*$/u'],
        'MAIL_PORT'=> ['string', 'regex:/^\S*$/u'],
        'MAIL_USERNAME'=> ['string', 'regex:/^\S*$/u'],
        'MAIL_PASSWORD'=> ['string', 'regex:/^\S*$/u'],
        'MAIL_FROM_ADDRESS'=> ['string', 'regex:/^\S*$/u']
    ];

    protected $messages = [
    'MAIL_MAILER.regex' => 'space is not allow',
    'MAIL_HOST.regex' => 'space is not allow',
    'MAIL_PORT.regex' => 'space is not allow',
    'MAIL_USERNAME.regex' => 'space is not allow',
    'MAIL_PASSWORD.regex' => 'space is not allow',
    'MAIL_FROM_ADDRESS.regex' => 'space is not allow',
    ];

    public function mail_smtp_config(){
        $this->validate();
        $env_data = [
            'MAIL_MAILER' => $this->MAIL_MAILER,
            'MAIL_HOST' => $this->MAIL_HOST,
            'MAIL_PORT' => $this->MAIL_PORT,
            'MAIL_USERNAME' => $this->MAIL_USERNAME,
            'MAIL_PASSWORD' => $this->MAIL_PASSWORD,
            'MAIL_FROM_ADDRESS' => $this->MAIL_FROM_ADDRESS,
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

        \Artisan::call('config:clear');
        $this->dispatch("swal.msg", title: 'Success', message: "Email configration has been Updated Successfully", icon: 'sucess');
    }

    public function mount(){
        $this->MAIL_MAILER = env('MAIL_MAILER');
        $this->MAIL_HOST = env('MAIL_HOST');
        $this->MAIL_PORT = env('MAIL_PORT');
        $this->MAIL_USERNAME = env('MAIL_USERNAME');
        $this->MAIL_PASSWORD = env('MAIL_PASSWORD');
        $this->MAIL_FROM_ADDRESS = env('MAIL_FROM_ADDRESS');
    }
};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Mail Setting' />
    <!-- -/page title -->

    <div class=" container">
        <div class=" row">
            <div class=" col-md-6">

                <div class="form-group">
                    <label class=" kodchasan-regular fs-18">Mail Mailer</label>
                    <input type="text" class="form-control" wire:model.live.blur='MAIL_MAILER' placeholder="MAIL_MAILER">
                    @error('MAIL_MAILER')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class=" kodchasan-regular fs-18">Mail Host</label>
                    <input type="text" class="form-control" wire:model.live.blur='MAIL_HOST' placeholder="MAIL_HOST">
                    @error('MAIL_HOST')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class=" kodchasan-regular fs-18">Mail Port</label>
                    <input type="text" class="form-control" wire:model.live.blur='MAIL_PORT' placeholder="MAIL_PORT">
                    @error('MAIL_PORT')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

            </div>
            <div class=" col-md-6">

                <div class="form-group">
                    <label class=" kodchasan-regular fs-18">Mail User Name</label>
                    <input type="text" class="form-control" wire:model.live.blur='MAIL_USERNAME' placeholder="MAIL_USERNAME">
                    @error('MAIL_USERNAME')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class=" kodchasan-regular fs-18">Mail Password</label>
                    <input type="text" class="form-control" wire:model.live.blur='MAIL_PASSWORD' placeholder="MAIL_PASSWORD">
                    @error('MAIL_PASSWORD')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class=" kodchasan-regular fs-18">Mail Form Address</label>
                    <input type="text" class="form-control" wire:model.live.blur='MAIL_FROM_ADDRESS' placeholder="MAIL_FROM_ADDRESS">
                    @error('MAIL_FROM_ADDRESS')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

            </div>
        </div>

        <div class=" row justify-content-center mt-2">
            <div class=" col-6 center-flex"> <button wire:loading.attr="disabled" wire:click='mail_smtp_config' class=" btn btn-primary">
                <spa wire:loading.remove>Save Change</spa>
                <span wire:loading>...</span>
            </button> </div>
        </div>
    </div>
</section>