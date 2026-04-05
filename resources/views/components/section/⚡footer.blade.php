<?php

use Livewire\Component;
use App\Models\footer_images;
use App\Models\footer_address;

new class extends Component
{
    public $images = [];
    public $contactAddress;

    public function mount(){
        $this->images = footer_images::inRandomOrder()->limit(6)->get();
        $this->contactAddress = footer_address::first();
    }

};
?>


<footer class="footer-bg text-white">
    <div class="container">
        <div class="row g-5 g-md-4 g-lg-2 py-5">
            <div class="col-md-6 col-lg-3">
                <div>
                    <div class="h2 kodchasan-bold mb-4">Quick Link</div>

                    <ul class="list-group">
                        <li class="footer_list_item list-group-item bg-transparent">
                            <span class="footer_icon">
                                <svg width="100%" height="100%" style="fill: white" 
                                    viewBox="0 0 512 512">
                                    <path
                                        d="M428.8 137.6h-86.177a115.52 115.52 0 0 0 2.176-22.4c0-47.914-35.072-83.2-92-83.2-45.314 0-57.002 48.537-75.707 78.784-7.735 12.413-16.994 23.317-25.851 33.253l-.131.146-.129.148C135.662 161.807 127.764 168 120.8 168h-2.679c-5.747-4.952-13.536-8-22.12-8H32c-17.673 0-32 12.894-32 28.8v230.4C0 435.106 14.327 448 32 448h64c8.584 0 16.373-3.048 22.12-8h2.679c28.688 0 67.137 40 127.2 40h21.299c62.542 0 98.8-38.658 99.94-91.145 12.482-17.813 18.491-40.785 15.985-62.791A93.148 93.148 0 0 0 393.152 304H428.8c45.435 0 83.2-37.584 83.2-83.2 0-45.099-38.101-83.2-83.2-83.2zm0 118.4h-91.026c12.837 14.669 14.415 42.825-4.95 61.05 11.227 19.646 1.687 45.624-12.925 53.625 6.524 39.128-10.076 61.325-50.6 61.325H248c-45.491 0-77.21-35.913-120-39.676V215.571c25.239-2.964 42.966-21.222 59.075-39.596 11.275-12.65 21.725-25.3 30.799-39.875C232.355 112.712 244.006 80 252.8 80c23.375 0 44 8.8 44 35.2 0 35.2-26.4 53.075-26.4 70.4h158.4c18.425 0 35.2 16.5 35.2 35.2 0 18.975-16.225 35.2-35.2 35.2zM88 384c0 13.255-10.745 24-24 24s-24-10.745-24-24 10.745-24 24-24 24 10.745 24 24z" />
                                </svg>
                            </span>
                            <a class="fs-18 kodchasan-bold un-link text-white" href="#">About us</a>
                        </li>

                        <li class="footer_list_item list-group-item bg-transparent">
                            <span class="footer_icon">
                                <svg width="100%" height="100%" style="fill: white" 
                                    viewBox="0 0 512 512">
                                    <path
                                        d="M428.8 137.6h-86.177a115.52 115.52 0 0 0 2.176-22.4c0-47.914-35.072-83.2-92-83.2-45.314 0-57.002 48.537-75.707 78.784-7.735 12.413-16.994 23.317-25.851 33.253l-.131.146-.129.148C135.662 161.807 127.764 168 120.8 168h-2.679c-5.747-4.952-13.536-8-22.12-8H32c-17.673 0-32 12.894-32 28.8v230.4C0 435.106 14.327 448 32 448h64c8.584 0 16.373-3.048 22.12-8h2.679c28.688 0 67.137 40 127.2 40h21.299c62.542 0 98.8-38.658 99.94-91.145 12.482-17.813 18.491-40.785 15.985-62.791A93.148 93.148 0 0 0 393.152 304H428.8c45.435 0 83.2-37.584 83.2-83.2 0-45.099-38.101-83.2-83.2-83.2zm0 118.4h-91.026c12.837 14.669 14.415 42.825-4.95 61.05 11.227 19.646 1.687 45.624-12.925 53.625 6.524 39.128-10.076 61.325-50.6 61.325H248c-45.491 0-77.21-35.913-120-39.676V215.571c25.239-2.964 42.966-21.222 59.075-39.596 11.275-12.65 21.725-25.3 30.799-39.875C232.355 112.712 244.006 80 252.8 80c23.375 0 44 8.8 44 35.2 0 35.2-26.4 53.075-26.4 70.4h158.4c18.425 0 35.2 16.5 35.2 35.2 0 18.975-16.225 35.2-35.2 35.2zM88 384c0 13.255-10.745 24-24 24s-24-10.745-24-24 10.745-24 24-24 24 10.745 24 24z" />
                                </svg>
                            </span>
                            <a class="fs-18 kodchasan-bold un-link text-white" href="#">Contact us</a>
                        </li>

                        <li class="footer_list_item list-group-item bg-transparent">
                            <span class="footer_icon">
                                <svg width="100%" height="100%" style="fill: white" 
                                    viewBox="0 0 512 512">
                                    <path
                                        d="M428.8 137.6h-86.177a115.52 115.52 0 0 0 2.176-22.4c0-47.914-35.072-83.2-92-83.2-45.314 0-57.002 48.537-75.707 78.784-7.735 12.413-16.994 23.317-25.851 33.253l-.131.146-.129.148C135.662 161.807 127.764 168 120.8 168h-2.679c-5.747-4.952-13.536-8-22.12-8H32c-17.673 0-32 12.894-32 28.8v230.4C0 435.106 14.327 448 32 448h64c8.584 0 16.373-3.048 22.12-8h2.679c28.688 0 67.137 40 127.2 40h21.299c62.542 0 98.8-38.658 99.94-91.145 12.482-17.813 18.491-40.785 15.985-62.791A93.148 93.148 0 0 0 393.152 304H428.8c45.435 0 83.2-37.584 83.2-83.2 0-45.099-38.101-83.2-83.2-83.2zm0 118.4h-91.026c12.837 14.669 14.415 42.825-4.95 61.05 11.227 19.646 1.687 45.624-12.925 53.625 6.524 39.128-10.076 61.325-50.6 61.325H248c-45.491 0-77.21-35.913-120-39.676V215.571c25.239-2.964 42.966-21.222 59.075-39.596 11.275-12.65 21.725-25.3 30.799-39.875C232.355 112.712 244.006 80 252.8 80c23.375 0 44 8.8 44 35.2 0 35.2-26.4 53.075-26.4 70.4h158.4c18.425 0 35.2 16.5 35.2 35.2 0 18.975-16.225 35.2-35.2 35.2zM88 384c0 13.255-10.745 24-24 24s-24-10.745-24-24 10.745-24 24-24 24 10.745 24 24z" />
                                </svg>
                            </span>
                            <a class="fs-18 kodchasan-bold un-link text-white" href="#">FAQs & Help</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div>
                    <div class="h2 kodchasan-bold mb-4">Contact</div>

                    <address>
                        <p class="kodchasan-regular fs-18">{{$this->contactAddress?->address}}</p>
                        <p>
                            <a class="un-link fs-18 text-white kodchasan-regular" href="{{$this->contactAddress?->phone}}">{{$this->contactAddress?->phone}}</a>
                        </p>
                        <p>
                            <a class="un-link fs-18 text-white kodchasan-regular"
                                href="{{$this->contactAddress?->email}}">{{$this->contactAddress?->email}}</a>
                        </p>
                    </address>

                    <div class="d-flex gap-2 mt-2">
                        @if ($this->contactAddress?->twiter)                          
                        <a class="d-inline-block un-link" href="{{$this->contactAddress?->twiter}}">
                            <span class="d-inline-block social_icon">
                                <svg width="100%" height="100%" style="fill: white" viewBox="0 0 512 512">
                                    <path
                                        d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z" />
                                </svg>
                            </span>
                        </a>
                        @endif

                        @if ($this->contactAddress?->facebook)                            
                        <a class="d-inline-block un-link" href="{{$this->contactAddress?->facebook}}">
                            <span class="d-inline-block social_icon">
                                <svg width="100%" height="100%" style="fill: white" 
                                    viewBox="0 0 448 512">
                                    
                                    <path
                                        d="M400 32H48A48 48 0 0 0 0 80v352a48 48 0 0 0 48 48h137.25V327.69h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48 27.14 0 55.52 4.84 55.52 4.84v61h-31.27c-30.81 0-40.42 19.12-40.42 38.73V256h68.78l-11 71.69h-57.78V480H400a48 48 0 0 0 48-48V80a48 48 0 0 0-48-48z" />
                                </svg>
                            </span>
                        </a>
                        @endif

                        @if ($this->contactAddress?->youtube)                            
                        <a class="d-inline-block un-link" href="{{$this->contactAddress?->youtube}}">
                            <span class="d-inline-block social_icon">
                                <svg width="100%" height="100%" style="fill: white" 
                                    viewBox="0 0 576 512">
                                    <path
                                        d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z" />
                                </svg>
                            </span>
                        </a>
                        @endif

                        @if ($this->contactAddress?->linkdin)                            
                        <a class="d-inline-block un-link" href="{{$this->contactAddress?->linkdin}}">
                            <span class="d-inline-block social_icon">
                                <svg width="100%" height="100%" style="fill: white" 
                                    viewBox="0 0 448 512">
                                    
                                    <path
                                        d="M416 32H31.9C14.3 32 0 46.5 0 64.3v383.4C0 465.5 14.3 480 31.9 480H416c17.6 0 32-14.5 32-32.3V64.3c0-17.8-14.4-32.3-32-32.3zM135.4 416H69V202.2h66.5V416zm-33.2-243c-21.3 0-38.5-17.3-38.5-38.5S80.9 96 102.2 96c21.2 0 38.5 17.3 38.5 38.5 0 21.3-17.2 38.5-38.5 38.5zm282.1 243h-66.4V312c0-24.8-.5-56.7-34.5-56.7-34.6 0-39.9 27-39.9 54.9V416h-66.4V202.2h63.7v29.2h.9c8.9-16.8 30.6-34.5 62.9-34.5 67.2 0 79.7 44.3 79.7 101.9V416z" />
                                </svg>
                            </span>
                        </a>
                        @endif

                        @if ($this->contactAddress?->telegram)                            
                        <a class="d-inline-block un-link" href="{{$this->contactAddress?->telegram}}">
                            <span class="d-inline-block social_icon">
                                <svg width="100%" height="100%" style="fill: white" 
                                    viewBox="0 0 496 512">
                                    
                                    <path
                                        d="M248 8C111 8 0 119 0 256s111 248 248 248 248-111 248-248S385 8 248 8zm121.8 169.9l-40.7 191.8c-3 13.6-11.1 16.9-22.4 10.5l-62-45.7-29.9 28.8c-3.3 3.3-6.1 6.1-12.5 6.1l4.4-63.1 114.9-103.8c5-4.4-1.1-6.9-7.7-2.5l-142 89.4-61.2-19.1c-13.3-4.2-13.6-13.3 2.8-19.7l239.1-92.2c11.1-4 20.8 2.7 17.2 19.5z" />
                                </svg>
                            </span>
                        </a>
                        @endif

                        @if ($this->contactAddress?->instagram)                            
                        <a class="d-inline-block un-link" href="{{$this->contactAddress?->instagram}}">
                            <span class="d-inline-block social_icon">
                                <svg width="100%" height="100%" style="fill: white" viewBox="0 0 448 512">
                                    <path
                                        d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z" />
                                </svg>
                            </span>
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div>
                    <div class="h2 kodchasan-bold mb-4">Gelary</div>

                    <div class="row g-2">
                        @foreach ($images as $item)                            
                            <div class="col-4">
                                <a class=" un-link d-inline-block" href="{{$item->url}}"><img class="img-fluid bg-light p-1" src="{{route('img',$item->img)}}" alt="" /></a>
                            </div>
                        @endforeach

                        
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div>
                    <div class="h2 kodchasan-bold mb-4">Newsletter</div>
                    <form action="#">
                        <p class="kodchasan-regular fs-18">
                            Dolor amet sit justo amet elitr clita ipsum elitr est.
                        </p>

                        <div class="position-relative">
                            <input class="footer_input w-100 fs-20 kodchasan-regular p-2" type="email" name="email" />
                            <button
                                class="footer_submit kodchasan-semibold px-2 py-1 fs-18 position-absolute bg-dark text-light border-0 btn-outline-primary"
                                type="submit">
                                Signup
                            </button>
                        </div>
                    </form>

                    <div class=" pt-3">
                        <div>
                            <button id="installBtn" class="d-hide">Install App</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr class="footer_divider" />

        <p class="text-center kodchasan-semibold fs-18 pb-3">
            © Your Site Name, All Right Reserved. Designed By HTML Codex
        </p>
    </div>
</footer>
