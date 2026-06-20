<?php

use Livewire\Component;
use \DrewM\MailChimp\MailChimp;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;

new class extends Component
{
    #[Validate('required|email')]
    public $mail;

    public function subscribe(){

        try {
            //code...
                $this->validate();
        
                $MailChimp = new MailChimp(env('MAILCHIMP_API_KEY'));
                $list_id = env('MAILCHIMP_LIST_ID');
                $result = $MailChimp->post("lists/$list_id/members", [
                    'email_address' => $this->mail,
                    'status' => 'subscribed',
                ]);
        
                
                $this->mail = '';
        
                if ($MailChimp->success()) {
                    $this->dispatch("swal.alete", title: 'Success', message: "Awesome! Check your inbox.", icon: 'success');
                }else {
                    $this->dispatch("swal.alete", title: 'Faill', message: "subscribe is faill", icon: 'success');
                }
        } catch (\Exception $e) {
            Log::error('Mailchamp: ' . $e->getMessage());
        }

        
    }
};
?>

<div>
    <form>
        <p class="kodchasan-regular fs-18">
            Dolor amet sit justo amet elitr clita ipsum elitr est.
        </p>
    
        <div class="position-relative">
            <input wire:model.live='mail' class="footer_input w-100 fs-20 kodchasan-regular p-2" type="email" name="email" />
            <button wire:click='subscribe'
                class="footer_submit kodchasan-semibold px-2 py-1 fs-18 position-absolute bg-dark text-light border-0 btn-outline-primary"
                type="button">
                Signup
            </button>
        </div>
        @error('mail')
            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
        @enderror
    </form>
</div>