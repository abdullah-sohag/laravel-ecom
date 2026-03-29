<?php

use Livewire\Component;
use Soap\ShoppingCart\Facades\ShoppingCart;
use Livewire\Attributes\On;



new class extends Component
{
    public $cart_items_num, $wishlist_items_num;

    
    
    public function remov_cart($rw_id){
        
        ShoppingCart::instance('default')->remove($rw_id);
        $this->cart_items_num = ShoppingCart::instance('default')->content()->count();
    }

    #[On('cart-counter')]
    public function cart_items_num_get(){
        $this->cart_items_num = ShoppingCart::instance('default')->content()->count();
    }

    #[On('wishlist-counter')]
    public function wishlist_items_num_get(){
        $this->wishlist_items_num = ShoppingCart::instance('wishlist')->content()->count();
    }

    public function mount(){
        $this->cart_items_num_get();
        $this->wishlist_items_num_get();
    }

   

    
};
?>


<header id="header" class="secondary-bg py-4 position-relative">
    
    <div class="container">
        <div class="row">
            <div class="col-3 col-xl-8 order-xl-1 center-flex gap-3 justify-content-xl-between ps-xl-4">
                <!-- menu -->
                <div class=" ">
                    <span onclick="mainMenu()" class="d-block icon_holdr pointer d-xl-none">
                        <svg width="100%" height="100%" viewBox="0 0 512 512">
                            <line x1="88" y1="152" x2="424" y2="152" style="
                            fill: none;
                            stroke: var(--primary-color);
                            stroke-linecap: round;
                            stroke-miterlimit: 10;
                            stroke-width: 48px;
                            ">
                            </line>
                            <line x1="88" y1="256" x2="424" y2="256" style="
                                fill: none;
                                stroke: var(--primary-color);
                                stroke-linecap: round;
                                stroke-miterlimit: 10;
                                stroke-width: 48px;
                                ">
                            </line>
                            <line x1="88" y1="360" x2="424" y2="360" style="
                                fill: none;
                                stroke: var(--primary-color);
                                stroke-linecap: round;
                                stroke-miterlimit: 10;
                                stroke-width: 48px;
                                ">
                            </line>
                        </svg>
                    </span>

                    <!-- nav -->
                    <nav id="main_menu"
                        class="position-absolute position-xl-static primary-bg secondary-color menus d-hide d-xl-block">
                        <div class="w-100">
                            <div class="position-relative w-100 d-xl-none">
                                <div class="nav_exit position-absolute d-inline-block icon_holdr pointer"
                                    onclick="mainMenu()">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                        fill="currentColor" class="bi bi-x" viewBox="0 0 16 16">
                                        <path style="fill: var(--primary-color)"
                                            d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708" />
                                    </svg>
                                </div>
                            </div>

                            <!-- menu -->
                            <ul class="unstyle-list d-xl-flex">
                                <li>
                                    <a class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                        href="{{route('home')}}" wire:navigate>Home</a>
                                </li>

                                <li class="position-xl-relative">
                                    <a onclick="childMenu(this)"
                                        class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                        href="#">About</a>

                                    <!--sub menu label 2-->
                                    <div
                                        class="label_2_menu position-absolute d-hide d-xl-block primary-bg secondary-color">
                                        <div onclick="parentMenu(this)"
                                            class="pointer pointer kodchasan-bold fs-16 p-2 ps-3 secondary-color d-flex align-items-center d-xl-none">
                                            <span class="icon_holdr d-inline-block">
                                                <svg width="100%" height="100%" viewBox="0 0 256 512">
                                                    <path
                                                        d="M31.7 239l136-136c9.4-9.4 24.6-9.4 33.9 0l22.6 22.6c9.4 9.4 9.4 24.6 0 33.9L127.9 256l96.4 96.4c9.4 9.4 9.4 24.6 0 33.9L201.7 409c-9.4 9.4-24.6 9.4-33.9 0l-136-136c-9.5-9.4-9.5-24.6-.1-34z" />
                                                </svg>
                                            </span>

                                            <span class="d-inline-block w-mx-contant text-center">About</span>
                                        </div>

                                        <ul class="l2_menu unstyle-list position-xl-absolute">
                                            <li>
                                                <a class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                                    href="#">Sub item 2</a>
                                            </li>

                                            <li class="position-xl-relative">
                                                <a onclick="childMenu(this)"
                                                    class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                                    href="#">Trems and condition</a>

                                                <!-- sub menu label3 -->
                                                <div
                                                    class="label_3_menu position-absolute d-hide d-xl-block primary-bg secondary-color">
                                                    <div onclick="parentMenu(this)"
                                                        class="pointer kodchasan-bold fs-16 p-2 ps-3 secondary-color d-flex align-items-center d-xl-none">
                                                        <span class="icon_holdr d-inline-block">
                                                            <svg width="100%" height="100%" viewBox="0 0 256 512">
                                                                <path
                                                                    d="M31.7 239l136-136c9.4-9.4 24.6-9.4 33.9 0l22.6 22.6c9.4 9.4 9.4 24.6 0 33.9L127.9 256l96.4 96.4c9.4 9.4 9.4 24.6 0 33.9L201.7 409c-9.4 9.4-24.6 9.4-33.9 0l-136-136c-9.5-9.4-9.5-24.6-.1-34z" />
                                                            </svg>
                                                        </span>

                                                        <span class="d-inline-block w-mx-contant text-center">Trems and
                                                            condition</span>
                                                    </div>

                                                    <ul class="l3_menu menu_list_3 unstyle-list position-xl-absolute">
                                                        <li>
                                                            <a class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                                                href="#">label item 3</a>
                                                        </li>
                                                        <li>
                                                            <a class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                                                href="#">label item 3</a>
                                                        </li>
                                                        <li>
                                                            <a class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                                                href="#">label item 3</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <!-- sub menu label3 -->
                                            </li>

                                            <li>
                                                <a class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                                    href="#">Sub item 2</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <!--sub menu label 2-->
                                </li>

                                <li>
                                    <a class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                        href="{{route('shop')}}" wire:navigate>Shop</a>
                                </li>

                                <li class="position-xl-relative">
                                    <a onclick="childMenu(this)"
                                        class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                        href="#">About</a>

                                    <!--sub menu label 2-->
                                    <div class="label_2_menu position-absolute d-hide d-xl-block">
                                        <div onclick="parentMenu(this)"
                                            class="pointer pointer kodchasan-bold fs-16 p-2 ps-3 secondary-color d-flex align-items-center d-xl-none">
                                            <span class="icon_holdr d-inline-block">
                                                <svg width="100%" height="100%" viewBox="0 0 256 512">
                                                    <path
                                                        d="M31.7 239l136-136c9.4-9.4 24.6-9.4 33.9 0l22.6 22.6c9.4 9.4 9.4 24.6 0 33.9L127.9 256l96.4 96.4c9.4 9.4 9.4 24.6 0 33.9L201.7 409c-9.4 9.4-24.6 9.4-33.9 0l-136-136c-9.5-9.4-9.5-24.6-.1-34z" />
                                                </svg>
                                            </span>

                                            <span class="d-inline-block w-mx-contant text-center">About</span>
                                        </div>

                                        <ul class="l2_menu unstyle-list position-xl-absolute">
                                            <li>
                                                <a class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                                    href="#">Sub item 2</a>
                                            </li>

                                            <li class="position-xl-relative">
                                                <a onclick="childMenu(this)"
                                                    class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                                    href="#">Trems and condition</a>

                                                <!-- sub menu label3 -->
                                                <div class="label_3_menu position-absolute d-hide d-xl-block">
                                                    <div onclick="parentMenu(this)"
                                                        class="pointer kodchasan-bold fs-16 p-2 ps-3 secondary-color d-flex align-items-center d-xl-none">
                                                        <span class="icon_holdr d-inline-block">
                                                            <svg width="100%" height="100%" viewBox="0 0 256 512">
                                                                <path
                                                                    d="M31.7 239l136-136c9.4-9.4 24.6-9.4 33.9 0l22.6 22.6c9.4 9.4 9.4 24.6 0 33.9L127.9 256l96.4 96.4c9.4 9.4 9.4 24.6 0 33.9L201.7 409c-9.4 9.4-24.6 9.4-33.9 0l-136-136c-9.5-9.4-9.5-24.6-.1-34z" />
                                                            </svg>
                                                        </span>

                                                        <span class="d-inline-block w-mx-contant text-center">Trems and
                                                            condition</span>
                                                    </div>

                                                    <ul class="l3_menu menu_list_3 unstyle-list position-xl-absolute">
                                                        <li>
                                                            <a class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                                                href="#">label item 3</a>
                                                        </li>
                                                        <li>
                                                            <a class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                                                href="#">label item 3</a>
                                                        </li>
                                                        <li>
                                                            <a class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                                                href="#">label item 3</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <!-- sub menu label3 -->
                                            </li>

                                            <li>
                                                <a class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                                    href="#">Sub item 2</a>
                                            </li>

                                            <li class="position-xl-relative">
                                                <a onclick="childMenu(this)"
                                                    class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                                    href="#">Trems and condition</a>

                                                <!-- sub menu label3 -->
                                                <div class="label_3_menu position-absolute d-hide d-xl-block">
                                                    <div onclick="parentMenu(this)"
                                                        class="pointer kodchasan-bold fs-16 p-2 ps-3 secondary-color d-flex align-items-center d-xl-none">
                                                        <span class="icon_holdr d-inline-block">
                                                            <svg width="100%" height="100%" viewBox="0 0 256 512">
                                                                <path
                                                                    d="M31.7 239l136-136c9.4-9.4 24.6-9.4 33.9 0l22.6 22.6c9.4 9.4 9.4 24.6 0 33.9L127.9 256l96.4 96.4c9.4 9.4 9.4 24.6 0 33.9L201.7 409c-9.4 9.4-24.6 9.4-33.9 0l-136-136c-9.5-9.4-9.5-24.6-.1-34z" />
                                                            </svg>
                                                        </span>

                                                        <span class="d-inline-block w-mx-contant text-center">Trems and
                                                            condition</span>
                                                    </div>

                                                    <ul class="l3_menu menu_list_3 unstyle-list position-xl-absolute">
                                                        <li>
                                                            <a class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                                                href="#">label item 3</a>
                                                        </li>
                                                        <li>
                                                            <a class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                                                href="#">label item 3</a>
                                                        </li>
                                                        <li>
                                                            <a class="un-link kodchasan-bold fs-19 p-2 ps-3 secondary-color text-decoration-none navlink"
                                                                href="#">label item 3</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <!-- sub menu label3 -->
                                            </li>
                                        </ul>
                                    </div>
                                    <!--sub menu label 2-->
                                </li>
                            </ul>
                            <!-- -/ menu -->
                        </div>
                    </nav>
                    <!-- -/ nav -->

                </div>
                <!-- -/ menu -->

                <!-- search -->
                <div>
                    <span onclick="searchBox()" class="d-block icon_holdr pointer">
                        <svg width="100%" height="100%" viewBox="0 0 512 512">
                            <path style="fill: var(--primary-color)"
                                d="M456.69,421.39,362.6,327.3a173.81,173.81,0,0,0,34.84-104.58C397.44,126.38,319.06,48,222.72,48S48,126.38,48,222.72s78.38,174.72,174.72,174.72A173.81,173.81,0,0,0,327.3,362.6l94.09,94.09a25,25,0,0,0,35.3-35.3ZM97.92,222.72a124.8,124.8,0,1,1,124.8,124.8A124.95,124.95,0,0,1,97.92,222.72Z" />
                        </svg>
                    </span>

                    
                    <div wire:ignore id="searchBox" class="search_box position-absolute bg-light d-hide">
                        <livewire:utility.search_bar />
                    </div>
                    
                </div>
                <!-- -/ search -->
            </div>
                
            <!-- logo -->
            <div class="col-5 col-xl-2 order-xl-0 center-flex">
                <a class="d-inline-block" href="#">
                    <img class="img-full" src="./assets/logo-2_d42c63ce-1f56-4af2-a68f-a4cc3a91bd07.png" alt="Logo" />
                </a>
            </div>
            <!-- -/ logo -->

            <div class="col-4 col-xl-2 order-xl-2 center-flex">

                <div class=" position-relative navigat_menu_content">
                    @guest

                    <a class="un-link icon_holdr d-inline-block" href="{{route('login')}}" wire:navigate>
                        <svg class="icon_v" width="100%" height="100%" viewBox="0 0 496 512">
                            <path style="fill: var(--primary-color)"
                                d="M248 104c-53 0-96 43-96 96s43 96 96 96 96-43 96-96-43-96-96-96zm0 144c-26.5 0-48-21.5-48-48s21.5-48 48-48 48 21.5 48 48-21.5 48-48 48zm0-240C111 8 0 119 0 256s111 248 248 248 248-111 248-248S385 8 248 8zm0 448c-49.7 0-95.1-18.3-130.1-48.4 14.9-23 40.4-38.6 69.6-39.5 20.8 6.4 40.6 9.6 60.5 9.6s39.7-3.1 60.5-9.6c29.2 1 54.7 16.5 69.6 39.5-35 30.1-80.4 48.4-130.1 48.4zm162.7-84.1c-24.4-31.4-62.1-51.9-105.1-51.9-10.2 0-26 9.6-57.6 9.6-31.5 0-47.4-9.6-57.6-9.6-42.9 0-80.6 20.5-105.1 51.9C61.9 339.2 48 299.2 48 256c0-110.3 89.7-200 200-200s200 89.7 200 200c0 43.2-13.9 83.2-37.3 115.9z">
                            </path>
                        </svg>
                    </a>

                    @else

                    <div class="un-link icon_holdr d-inline-block">
                        <svg class="icon_v" width="100%" height="100%" viewBox="0 0 496 512">
                            <path style="fill: var(--primary-color)"
                                d="M248 104c-53 0-96 43-96 96s43 96 96 96 96-43 96-96-43-96-96-96zm0 144c-26.5 0-48-21.5-48-48s21.5-48 48-48 48 21.5 48 48-21.5 48-48 48zm0-240C111 8 0 119 0 256s111 248 248 248 248-111 248-248S385 8 248 8zm0 448c-49.7 0-95.1-18.3-130.1-48.4 14.9-23 40.4-38.6 69.6-39.5 20.8 6.4 40.6 9.6 60.5 9.6s39.7-3.1 60.5-9.6c29.2 1 54.7 16.5 69.6 39.5-35 30.1-80.4 48.4-130.1 48.4zm162.7-84.1c-24.4-31.4-62.1-51.9-105.1-51.9-10.2 0-26 9.6-57.6 9.6-31.5 0-47.4-9.6-57.6-9.6-42.9 0-80.6 20.5-105.1 51.9C61.9 339.2 48 299.2 48 256c0-110.3 89.7-200 200-200s200 89.7 200 200c0 43.2-13.9 83.2-37.3 115.9z">
                            </path>
                        </svg>
                    </div>

                    <div class=" position-absolute navigat_menu border border-1 border-primary secondary-bg p-1">

                        <form class=" shadow my-1" action="{{route('logout')}}" method="POST">
                            @csrf
                            <button class="btn p-0 primary-color fs-18" type="submit">
                                Log out
                            </button>
                        </form>
                        <a class="un-link d-inline-block primary-color fs-18 shadow my-1" href="{{route('admin')}}" wire:navigate>Dashboard</a>
                        <a class="un-link d-inline-block primary-color fs-18 shadow my-1 btn" href="{{route('user.order')}}">Orders</a>
                    </div>
                    @endguest
                </div>

                <!-- cart area -->
                <div>

                    <button onclick="cartContents()" class="shopping_cart btn position-relative w-mx-contant ">
                        <div class="d-inline-block icon_holdr">
                            <svg fill="currentColor" class="bi bi-cart" viewBox="0 0 16 16" width="100%" height="100%">
                                <path style="fill: var(--primary-color)"
                                    d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l1.313 7h8.17l1.313-7zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
                            </svg>
                        </div>

                        <span wire:show="cart_items_num > 0" class="position-absolute kodchasan-regular fs-16 px-2 py-1">{{$this->cart_items_num}}</span>
                    </button>

                    <div id="cartContent" class="cart_content position-absolute d-hide secondary-bg">
                        <div>
                            <div class="center-flex">

                                <button onclick="cartContents()"
                                    class="btn kodchasan-regular fs-15 primary-color secondary-bg">
                                    <span class="d-inline-block icon_holdr">
                                        <svg width="100%" height="100%" fill="currentColor" class="bi bi-x"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708">
                                            </path>
                                        </svg>
                                    </span>
                                    close
                                </button>

                            </div>
                            <div
                                class="h2 kodchasan-medium fs-18 text-capitalize text-center border-1 border-bottom p-2 primary-color">
                                shopping cart
                            </div>

                            
                            

                            <div>
                                <!-- product items -->
                                <div class=" secondary-bg">
                                    
                                    
                                    @forelse (ShoppingCart::instance('default')->content() as $item)
                                        <div class=" d-flex align-items-center gap-1 my-1">
                                            <div class="on_cart_img">
                                                <img class=" img-full" src="{{route('img',$item->options->img)}}" alt="">
                                            </div>
                                            <div>
                                                <p class="m-0 p-0 kodchasan-regular primary-color">{{$item->name}}</p>
                                                <ul class=" list-group m-0 p-0 kodchasan-regular unstyle-list primary-color">
                                                    <li>
                                                        <b>Code: </b> <span>{{$item->options->sku}}</span>
                                                    </li>
                                                    @foreach ($item->options->attr as $v=>$k)
                                                        <li>
                                                            <b>{{$v}}:</b> <span>{{$k}}</span>
                                                        </li>
                                                    @endforeach
                                                    
                                                    <li>
                                                        {{$item->qty}}*{{$item->price}}
                                                    </li>
                                                    
                                                </ul>
                                            </div>
                                            <button wire:click="remov_cart('{{$item->rowId}}')" class="btn kodchasan-medium fs-16">-</button>
                                        </div>
                                    @empty
                                        <div class="center-flex p-4 kodchasan-regular fs-16">
                                            your cart is empty
                                        </div>
                                    @endforelse
                                        

                                </div>
                                <!-- product items -->

                                <div
                                    class=" px-2 mt-2 kodchasan-regular primary-color secondary-bg d-flex justify-content-between">
                                    <b>Total</b>
                                    <span class="amount">{{ShoppingCart::instance('default')->subtotal()}}</span>
                                </div>

                                <div class=" d-flex flex-column  gap-2 p-2">
                                    <button class=" btn kodchasan-bold fs-18 px-4 py-2 text-center bg-primary">Check out
                                        now</button>
                                    <a href="{{route('shopping.cart')}}" class=" btn kodchasan-bold fs-18 px-4 py-2 text-center bg-info">View
                                        Cart</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- -/ cart area -->

                <!-- wishlist area -->
                <div>

                    <a href="{{route('wishlist')}}" class="shopping_cart btn position-relative w-mx-contant ">
                        <div class="d-inline-block icon_holdr">
                            

                            <svg class="bi bi-cart" width="100%" height="100%" viewBox="0 0 512 512">
                                
                                <path
                                    d="M352.92,80C288,80,256,144,256,144s-32-64-96.92-64C106.32,80,64.54,124.14,64,176.81c-1.1,109.33,86.73,187.08,183,252.42a16,16,0,0,0,18,0c96.26-65.34,184.09-143.09,183-252.42C447.46,124.14,405.68,80,352.92,80Z"
                                    style="
                                                                    fill: none;
                                                                    stroke: var(--accent-color);
                                                                    stroke-linecap: round;
                                                                    stroke-linejoin: round;
                                                                    stroke-width: 32px;
                                                                ">
                                </path>
                            </svg>
                        </div>

                        <span wire:show="wishlist_items_num > 0" class="position-absolute kodchasan-regular fs-16 px-2 py-1">{{$this->wishlist_items_num}}</span>
                    </a>
                </div>
                <!-- -/ wishlist area -->
            </div>
        </div>
    </div>



</header>

