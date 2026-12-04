<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
 
new
#[Layout('layouts::admin')]
class extends Component
{
    public $GOOGLE_CLIENT_ID, $GOOGLE_CLIENT_SECRET;

    protected $rules = [
        'GOOGLE_CLIENT_ID'=> ['string', 'regex:/^\S*$/u'],
        'GOOGLE_CLIENT_SECRET'=> ['string', 'regex:/^\S*$/u']
    ];

    protected $messages = [
        'GOOGLE_CLIENT_ID.regex' => 'space is not allow',
        'GOOGLE_CLIENT_SECRET.regex' => 'space is not allow',
        ];

    public function google_auth_setup(){
        $this->validate();
        $env_data = [
            'GOOGLE_CLIENT_ID' => $this->GOOGLE_CLIENT_ID,
            'GOOGLE_CLIENT_SECRET' => $this->GOOGLE_CLIENT_SECRET,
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
        
        $this->dispatch("swal.msg", title: 'Success', message: "Google Auth configration has been Updated successfully", icon: 'sucess');
        \Artisan::call('config:clear');
    }

    public function mount(){
        $this->GOOGLE_CLIENT_ID = env('GOOGLE_CLIENT_ID');
        $this->GOOGLE_CLIENT_SECRET = env('GOOGLE_CLIENT_SECRET');
    }
};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Google Auth' />
    <!-- -/page title -->

    <div class=" container">
        <div class=" row">
            <div class="">

                <div class="form-group mt-2">
                    <label class=" kodchasan-regular fs-18">GOOGLE CLIENT ID</label>
                    <input type="text" class="form-control" wire:model.live.blur='GOOGLE_CLIENT_ID' placeholder="GOOGLE_CLIENT_ID">
                    @error('GOOGLE_CLIENT_ID')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

                <div class="form-group mt-2">
                    <label class=" kodchasan-regular fs-18">GOOGLE CLIENT SECRET</label>
                    <input type="text" class="form-control" wire:model.live.blur='GOOGLE_CLIENT_SECRET' placeholder="GOOGLE_CLIENT_SECRET">
                    @error('GOOGLE_CLIENT_SECRET')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

                <div class=" form-group mt-2">
                    <button wire:click='google_auth_setup' wire:loading.attr="disabled" class=" btn btn-primary">
                        <span wire:loading.remove>Save Change</span>
                        <span wire:loading>...</span>
                    </button>
                </div>

            </div>
        </div>
    </div>
</section>