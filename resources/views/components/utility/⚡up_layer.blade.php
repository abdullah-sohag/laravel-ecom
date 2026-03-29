<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div id="upLayer" class="up-layer position-sticky">
    <div class="center-flex flex-column gap-3">
        <a href="" class="btn shadow btn-bg pointer position-relative message-top-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 512 512"
                style="fill: var(--primary-color)" data-sg-is-observed="true">
                <path
                    d="M464 64H48C21.49 64 0 85.49 0 112v288c0 26.51 21.49 48 48 48h416c26.51 0 48-21.49 48-48V112c0-26.51-21.49-48-48-48zm0 48v40.805c-22.422 18.259-58.168 46.651-134.587 106.49-16.841 13.247-50.201 45.072-73.413 44.701-23.208.375-56.579-31.459-73.413-44.701C106.18 199.465 70.425 171.067 48 152.805V112h416zM48 400V214.398c22.914 18.251 55.409 43.862 104.938 82.646 21.857 17.205 60.134 55.186 103.062 54.955 42.717.231 80.509-37.199 103.053-54.947 49.528-38.783 82.032-64.401 104.947-82.653V400H48z"
                    data-sg-is-observed="true"></path>
            </svg>

            <span class="position-absolute">3+</span>
        </a>

        <a wire:ignore href="#header" id="toTop" class="btn shadow btn-bg pointer d-hide">
            <svg style="fill: brown" xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 320 512">
                <path
                    d="M177 159.7l136 136c9.4 9.4 9.4 24.6 0 33.9l-22.6 22.6c-9.4 9.4-24.6 9.4-33.9 0L160 255.9l-96.4 96.4c-9.4 9.4-24.6 9.4-33.9 0L7 329.7c-9.4-9.4-9.4-24.6 0-33.9l136-136c9.4-9.5 24.6-9.5 34-.1z" />
            </svg>
        </a>
    </div>

    @script
    <script>
        const toTop = document.querySelector("#toTop");
        window.onscroll = () => {
            if (window.scrollY >= 150) {
                if (toTop.classList.contains("d-hide")) {
                    toTop.classList.remove("d-hide");
                }
            } else {
                if (!toTop.classList.contains("d-hide")) {
                    toTop.classList.add("d-hide");
                }
            }
        };
    </script>
    @endscript

</div>