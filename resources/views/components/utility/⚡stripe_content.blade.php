<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>

    <form>
    
        <div id="card-element" class="form-control">
    
        </div>
    
    
        <button class="btn btn-primary" type="button" wire:loading.attr="disabled" onclick="createToken()">
            <span wire:loading.remove>Check Out</span>
            <span wire:loading>
                ...
            </span>
        </button>
    </form>
    
    @push('scripts')
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        const stripe = Stripe("{{ env('STRIPE_KEY') }}");
            const elements = stripe.elements();
            const cardElement = elements.create('card');
    
            cardElement.mount('#card-element');
    
            function createToken(){
                stripe.createToken(cardElement).then(r=>{
                    if (r.token) {
                        Livewire.dispatch('stripe_token_id', { id: r.token.id });
                    }
                })
            }
    </script>
    @endpush
</div>