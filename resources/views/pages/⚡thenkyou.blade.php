<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<main class="thenkyou_main secondary-bg primary-color kodchasan-regular position-relative">
    <div class=" center-flex flex-column">
        <h2>Thenk You For Your Order</h2>
        {{-- pwainbtn --}}
        <p>A confirmation email was sent</p>
        <a href="/">Continue to Shopping</a>
    </div>

    <div id="pwa_prompt_thankyoupage" class=" position-absolute w-25 primary-bg secondary-color pwa_prompt border rounded rounded-2 shadow d-hide">
        <div class=" w-100 h-100 center-flex flex-column p-3">
            <button id="canclePwaPrompt" class=" mt-1 align-self-end btn bg-transparent">
                <span class="close_btn_prompt d-inline-block">
                    <img class=" img-full" src="/img/icon/icons8-cancel-50.png" alt="">
                </span>
            </button>
            <div class="tkp_pwa_icon">
                <img class=" img-full" src="/img/icon/pwa-icon.png" alt="">
            </div>
            <p class=" kodchasan-regular fs-19">Install PWA App!</p>
            <button id="pwainbtn" class="d-hide btn btn-primary kodchasan-regular fs-18">Install</button>
        </div>
    </div>
    @push('scripts')
        <script>
            const pwa_prompt_thankyoupage = document.querySelector('#pwa_prompt_thankyoupage')
            const canclePwaPrompt = document.querySelector('#canclePwaPrompt')

            canclePwaPrompt.addEventListener('click',(e)=>{
                pwa_prompt_thankyoupage.classList.add('d-hide')
            })
        </script>
    @endpush
</main>
