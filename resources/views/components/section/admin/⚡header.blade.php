<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div class=" d-head d-flex justify-content-between align-items-center p-3 shadow">

    <div class="d-menu">
        <svg onclick="sidebarTaoggle()" class=" pointer" width="35" height="35"
            viewBox="0 0 512 512">

            <line x1="88" y1="152" x2="424" y2="152"
                style="fill:none;stroke:var(--primary-color);stroke-linecap:round;stroke-miterlimit:10;stroke-width:48px" />
            <line x1="88" y1="256" x2="424" y2="256"
                style="fill:none;stroke:var(--primary-color);stroke-linecap:round;stroke-miterlimit:10;stroke-width:48px" />
            <line x1="88" y1="360" x2="424" y2="360"
                style="fill:none;stroke:var(--primary-color);stroke-linecap:round;stroke-miterlimit:10;stroke-width:48px" />
        </svg>
    </div>

    <div class="head-right d-flex align-items-center gap-4 gap-md-5">
        <!-- search form -->
        <div class="d-search-form position-relative">

            <div class="search-icon pointer" onclick="showHide('searchArea')">
                <svg width="30" height="30" viewBox="0 0 512 512"
                    style="fill:var(--primary-color);">

                    <path
                        d="M456.69,421.39,362.6,327.3a173.81,173.81,0,0,0,34.84-104.58C397.44,126.38,319.06,48,222.72,48S48,126.38,48,222.72s78.38,174.72,174.72,174.72A173.81,173.81,0,0,0,327.3,362.6l94.09,94.09a25,25,0,0,0,35.3-35.3ZM97.92,222.72a124.8,124.8,0,1,1,124.8,124.8A124.95,124.95,0,0,1,97.92,222.72Z" />
                </svg>
            </div>
            <div id="searchArea" class="position-absolute shadow-sm form-area d-hide">
                <div class="d-flex align-items-center gap-1">
                    <form class=" w-100 center-flex p-3">
                        <input class="p-2 input-group-text w-75 fs-18" type="text" name="search">
                        <button class="btn bg-info p-3">
                            <svg width="20" height="20" viewBox="0 0 512 512"
                                style="fill:var(--primary-color);">

                                <path
                                    d="M456.69,421.39,362.6,327.3a173.81,173.81,0,0,0,34.84-104.58C397.44,126.38,319.06,48,222.72,48S48,126.38,48,222.72s78.38,174.72,174.72,174.72A173.81,173.81,0,0,0,327.3,362.6l94.09,94.09a25,25,0,0,0,35.3-35.3ZM97.92,222.72a124.8,124.8,0,1,1,124.8,124.8A124.95,124.95,0,0,1,97.92,222.72Z" />
                            </svg>
                        </button>
                    </form>
                    <span class=" primary-color fs-18 p-3 pointer" onclick="showHide('searchArea')">x</span>
                </div>
            </div>
        </div>
        <!-- -/ search form -->

        <!-- notification -->
        <div class="d-notefication-area position-relative">

            <div class="nodify-icon pointer" onclick="showHide('notefyContent')">
                <svg width="30" height="30" viewBox="0 0 448 512"
                    style="fill:var(--primary-color);">
        
                    <path
                        d="M439.39 362.29c-19.32-20.76-55.47-51.99-55.47-154.29 0-77.7-54.48-139.9-127.94-155.16V32c0-17.67-14.32-32-31.98-32s-31.98 14.33-31.98 32v20.84C118.56 68.1 64.08 130.3 64.08 208c0 102.3-36.15 133.53-55.47 154.29-6 6.45-8.66 14.16-8.61 21.71.11 16.4 12.98 32 32.1 32h383.8c19.12 0 32-15.6 32.1-32 .05-7.55-2.61-15.27-8.61-21.71zM67.53 368c21.22-27.97 44.42-74.33 44.53-159.42 0-.2-.06-.38-.06-.58 0-61.86 50.14-112 112-112s112 50.14 112 112c0 .2-.06.38-.06.58.11 85.1 23.31 131.46 44.53 159.42H67.53zM224 512c35.32 0 63.97-28.65 63.97-64H160.03c0 35.35 28.65 64 63.97 64z" />
                </svg>

                <span>3+</span>
            </div>

            <div id="notefyContent" class="notefy-content position-absolute shadow-sm p-1 secondary-bg d-hide">

                <div class="d-flex flex-column gap-1">

                    <div
                        class=" d-flex justify-content-between accent-bg primary-color align-items-center kodchasan-semibold fs-16 p-2">
                        <span>Notefication Center</span> <span class=" pointer p-1"
                            onclick="showHide('notefyContent')">X</span>
                    </div>

                    <a class=" un-link d-flex align-items-center justify-content-between">
                        <div class="notefication-icon rounded-circle">
                            <img class=" img-full" src="./assets/undraw_profile.svg" alt="">
                        </div>
                        <div>

                            <div><span>December 12, 2025</span></div>

                            <div class=" fs-14 primary-color kodchasan-bold"><span>I have the Photos that you
                                    order</span> <span>...</span></div>
                        </div>
                    </a>

                    <a class=" un-link d-flex align-items-center justify-content-between">
                        <div class="sender-img rounded-circle">
                            <img class=" img-full" src="./assets/undraw_profile.svg" alt="">
                        </div>
                        <div>

                            <div><span>December 7, 2025</span></div>

                            <div class=" fs-14 primary-color kodchasan-light"><span>I have the Photos that you
                                    order</span> <span>...</span></div>
                        </div>
                    </a>

                    <div class=" center-flex p-2">
                        <a class=" un-link kodchasan-regular fs-14" href="#">Read more Notification</a>
                    </div>

                </div>

            </div>

        </div>
        <!-- -/ notification -->

        <!-- messages -->
        <div class=" message-area position-relative">

            <div class="message-icon pointer" onclick="showHide('messageContent')">
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 512 512"
                    style="fill:var(--primary-color);">

                    <path
                        d="M464 64H48C21.49 64 0 85.49 0 112v288c0 26.51 21.49 48 48 48h416c26.51 0 48-21.49 48-48V112c0-26.51-21.49-48-48-48zm0 48v40.805c-22.422 18.259-58.168 46.651-134.587 106.49-16.841 13.247-50.201 45.072-73.413 44.701-23.208.375-56.579-31.459-73.413-44.701C106.18 199.465 70.425 171.067 48 152.805V112h416zM48 400V214.398c22.914 18.251 55.409 43.862 104.938 82.646 21.857 17.205 60.134 55.186 103.062 54.955 42.717.231 80.509-37.199 103.053-54.947 49.528-38.783 82.032-64.401 104.947-82.653V400H48z" />
                </svg>
                <span>3+</span>
            </div>

            <div id="messageContent" class="messages-content position-absolute shadow-sm p-1 secondary-bg d-hide">
                <div class="d-flex flex-column gap-1">

                    <div
                        class=" d-flex justify-content-between accent-bg primary-color align-items-center kodchasan-semibold fs-16 p-2">
                        <span>Message Center</span> <span class=" pointer" onclick="showHide('messageContent')">X</span>
                    </div>

                    <a class=" un-link d-flex align-items-center justify-content-between">
                        <div class="sender-img rounded-circle active-user">
                            <img class=" img-full" src="./assets/undraw_profile.svg" alt="">
                        </div>
                        <div>
                            <div class=" fs-14 primary-color kodchasan-bold"><span>I have the Photos that you
                                    order</span> <span>...</span></div>
                            <div><span>Jae Chun</span> <span>58m</span></div>
                        </div>
                    </a>

                    <a class=" un-link d-flex align-items-center justify-content-between">
                        <div class="sender-img rounded-circle offline-user">
                            <img class=" img-full" src="./assets/undraw_profile.svg" alt="">
                        </div>
                        <div>
                            <div class=" fs-14 primary-color kodchasan-light"><span>I have the Photos that you
                                    order</span> <span>...</span></div>
                            <div><span>Jae Chun</span> <span>58m</span></div>
                        </div>
                    </a>

                    <div class=" center-flex p-2">
                        <a class=" un-link kodchasan-regular fs-14" href="#">Read more Message</a>
                    </div>

                </div>
            </div>

        </div>
        <!-- -/ messages -->

        <!-- user options -->
        <div class=" user-area position-relative">
            <div class="user-icon pointer">
                <svg width="30" height="30" viewBox="0 0 448 512"
                    style="fill:var(--primary-color);">
                    
                    <path
                        d="M313.6 304c-28.7 0-42.5 16-89.6 16-47.1 0-60.8-16-89.6-16C60.2 304 0 364.2 0 438.4V464c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48v-25.6c0-74.2-60.2-134.4-134.4-134.4zM400 464H48v-25.6c0-47.6 38.8-86.4 86.4-86.4 14.6 0 38.3 16 89.6 16 51.7 0 74.9-16 89.6-16 47.6 0 86.4 38.8 86.4 86.4V464zM224 288c79.5 0 144-64.5 144-144S303.5 0 224 0 80 64.5 80 144s64.5 144 144 144zm0-240c52.9 0 96 43.1 96 96s-43.1 96-96 96-96-43.1-96-96 43.1-96 96-96z" />
                </svg>
            </div>

            <div id="profileOptions"
                class="position-absolute profile-menu secondary-bg shadow rounded d-hide user-options">
                <div class="menu-content d-flex flex-column">

                    <a class=" un-link pointer d-flex align-items-center gap-4 p-3">

                        <svg class=" ms-2" viewBox="0 0 448 512" width="20"
                            height="20">
                            <path style="fill:var(--primary-color);"
                                d="M325.4 289.2L224 390.6 122.6 289.2C54 295.3 0 352.2 0 422.4V464c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48v-41.6c0-70.2-54-127.1-122.6-133.2zM32 192c27.3 0 51.8-11.5 69.2-29.7 15.1 53.9 64 93.7 122.8 93.7 70.7 0 128-57.3 128-128S294.7 0 224 0c-50.4 0-93.6 29.4-114.5 71.8C92.1 47.8 64 32 32 32c0 33.4 17.1 62.8 43.1 80-26 17.2-43.1 46.6-43.1 80zm144-96h96c17.7 0 32 14.3 32 32H144c0-17.7 14.3-32 32-32z" />
                        </svg>

                        <div class=" kodchasan-regular primary-color fs-18">Profile</div>

                    </a>

                    <a class=" un-link pointer d-flex align-items-center gap-4 p-3">

                        <svg class=" ms-2" width="20" height="20" 
                            viewBox="0 0 640 512">
                            <path style="fill:var(--primary-color);"
                                d="M610.5 373.3c2.6-14.1 2.6-28.5 0-42.6l25.8-14.9c3-1.7 4.3-5.2 3.3-8.5-6.7-21.6-18.2-41.2-33.2-57.4-2.3-2.5-6-3.1-9-1.4l-25.8 14.9c-10.9-9.3-23.4-16.5-36.9-21.3v-29.8c0-3.4-2.4-6.4-5.7-7.1-22.3-5-45-4.8-66.2 0-3.3.7-5.7 3.7-5.7 7.1v29.8c-13.5 4.8-26 12-36.9 21.3l-25.8-14.9c-2.9-1.7-6.7-1.1-9 1.4-15 16.2-26.5 35.8-33.2 57.4-1 3.3.4 6.8 3.3 8.5l25.8 14.9c-2.6 14.1-2.6 28.5 0 42.6l-25.8 14.9c-3 1.7-4.3 5.2-3.3 8.5 6.7 21.6 18.2 41.1 33.2 57.4 2.3 2.5 6 3.1 9 1.4l25.8-14.9c10.9 9.3 23.4 16.5 36.9 21.3v29.8c0 3.4 2.4 6.4 5.7 7.1 22.3 5 45 4.8 66.2 0 3.3-.7 5.7-3.7 5.7-7.1v-29.8c13.5-4.8 26-12 36.9-21.3l25.8 14.9c2.9 1.7 6.7 1.1 9-1.4 15-16.2 26.5-35.8 33.2-57.4 1-3.3-.4-6.8-3.3-8.5l-25.8-14.9zM496 400.5c-26.8 0-48.5-21.8-48.5-48.5s21.8-48.5 48.5-48.5 48.5 21.8 48.5 48.5-21.7 48.5-48.5 48.5zM224 256c70.7 0 128-57.3 128-128S294.7 0 224 0 96 57.3 96 128s57.3 128 128 128zm201.2 226.5c-2.3-1.2-4.6-2.6-6.8-3.9l-7.9 4.6c-6 3.4-12.8 5.3-19.6 5.3-10.9 0-21.4-4.6-28.9-12.6-18.3-19.8-32.3-43.9-40.2-69.6-5.5-17.7 1.9-36.4 17.9-45.7l7.9-4.6c-.1-2.6-.1-5.2 0-7.8l-7.9-4.6c-16-9.2-23.4-28-17.9-45.7.9-2.9 2.2-5.8 3.2-8.7-3.8-.3-7.5-1.2-11.4-1.2h-16.7c-22.2 10.2-46.9 16-72.9 16s-50.6-5.8-72.9-16h-16.7C60.2 288 0 348.2 0 422.4V464c0 26.5 21.5 48 48 48h352c10.1 0 19.5-3.2 27.2-8.5-1.2-3.8-2-7.7-2-11.8v-9.2z" />
                        </svg>

                        <div class=" kodchasan-regular primary-color fs-18">Setting</div>

                    </a>

                    <a class=" un-link pointer d-flex align-items-center gap-4 p-3">

                        <svg class=" ms-2" width="20" height="20" 
                            viewBox="0 0 512 512">
                            <path style="fill:var(--primary-color);"
                                d="M256,112a56,56,0,1,1,56-56A56.06,56.06,0,0,1,256,112Z" />
                            <path style="fill:var(--primary-color);"
                                d="M432,112.8l-.45.12h0l-.42.13c-1,.28-2,.58-3,.89-18.61,5.46-108.93,30.92-172.56,30.92-59.13,0-141.28-22-167.56-29.47a73.79,73.79,0,0,0-8-2.58c-19-5-32,14.3-32,31.94,0,17.47,15.7,25.79,31.55,31.76v.28l95.22,29.74c9.73,3.73,12.33,7.54,13.6,10.84,4.13,10.59.83,31.56-.34,38.88l-5.8,45L150.05,477.44q-.15.72-.27,1.47l-.23,1.27h0c-2.32,16.15,9.54,31.82,32,31.82,19.6,0,28.25-13.53,32-31.94h0s28-157.57,42-157.57,42.84,157.57,42.84,157.57h0c3.75,18.41,12.4,31.94,32,31.94,22.52,0,34.38-15.74,32-31.94-.21-1.38-.46-2.74-.76-4.06L329,301.27l-5.79-45c-4.19-26.21-.82-34.87.32-36.9a1.09,1.09,0,0,0,.08-.15c1.08-2,6-6.48,17.48-10.79l89.28-31.21a16.9,16.9,0,0,0,1.62-.52c16-6,32-14.3,32-31.93S451,107.81,432,112.8Z" />
                        </svg>

                        <div class=" kodchasan-regular primary-color fs-18">Accesibility</div>

                    </a>

                    <a onclick="setTheme()" class=" un-link pointer d-flex align-items-center gap-4 p-3">

                        <svg  width="20" height="20" viewBox="0 0 512 512">
                            <path style="fill:var(--primary-color);"
                                d="M441,336.2l-.06-.05c-9.93-9.18-22.78-11.34-32.16-12.92l-.69-.12c-9.05-1.49-10.48-2.5-14.58-6.17-2.44-2.17-5.35-5.65-5.35-9.94s2.91-7.77,5.34-9.94l30.28-26.87c25.92-22.91,40.2-53.66,40.2-86.59S449.73,119.92,423.78,97c-35.89-31.59-85-49-138.37-49C223.72,48,162,71.37,116,112.11c-43.87,38.77-68,90.71-68,146.24s24.16,107.47,68,146.23c21.75,19.24,47.49,34.18,76.52,44.42a266.17,266.17,0,0,0,86.87,15h1.81c61,0,119.09-20.57,159.39-56.4,9.7-8.56,15.15-20.83,15.34-34.56C456.14,358.87,450.56,345.09,441,336.2ZM112,208a32,32,0,1,1,32,32A32,32,0,0,1,112,208Zm40,135a32,32,0,1,1,32-32A32,32,0,0,1,152,343Zm40-199a32,32,0,1,1,32,32A32,32,0,0,1,192,144Zm64,271a48,48,0,1,1,48-48A48,48,0,0,1,256,415Zm72-239a32,32,0,1,1,32-32A32,32,0,0,1,328,176Z" />
                        </svg>

                        <div class=" kodchasan-regular primary-color fs-18">Change Theme</div>

                    </a>

                    <a class=" un-link pointer d-flex align-items-center gap-4 p-3">

                        <svg class=" ms-2" width="20" height="20" 
                            viewBox="0 0 512 512">
                            <path style="fill:var(--primary-color);"
                                d="M497 273L329 441c-15 15-41 4.5-41-17v-96H152c-13.3 0-24-10.7-24-24v-96c0-13.3 10.7-24 24-24h136V88c0-21.4 25.9-32 41-17l168 168c9.3 9.4 9.3 24.6 0 34zM192 436v-40c0-6.6-5.4-12-12-12H96c-17.7 0-32-14.3-32-32V160c0-17.7 14.3-32 32-32h84c6.6 0 12-5.4 12-12V76c0-6.6-5.4-12-12-12H96c-53 0-96 43-96 96v192c0 53 43 96 96 96h84c6.6 0 12-5.4 12-12z" />
                        </svg>

                        <div class=" kodchasan-regular primary-color fs-18">Log out</div>

                    </a>

                </div>
            </div>
        </div>
        <!-- -/ user options -->

    </div>

</div>