<?php

use Livewire\Component;

new class extends Component
{
    
};
?>

<main class="secondary-bg pb-5 pb-lg-0 default">
    <!-- brand promotion baner -->
    <section>
        <div class="container primary-bg">
            <div>
                <div class="brand_slid splide" aria-label="Splide Basic HTML Example">
                    <div class="splide__track">
                        <ul class="splide__list">

                            <li class="splide__slide">
                                <a href="#" class="brand_carosel d-block un-link">
                                    <img class="img-full" src="/img/Borcelle.jpg" alt="" />
                                </a>
                            </li>
                            <li class="splide__slide">
                                <a href="#" class="brand_carosel d-block un-link">
                                    <img class="img-full" src="/img/Fantastic-flash-deal-450x300-mob_5.jpg" alt="" />
                                </a>
                            </li>
                            <li class="splide__slide">
                                <a href="#" class="brand_carosel d-block un-link">
                                    <img class="img-full" src="/img/Men_s-casuals-web-banner.jpg" alt="" />
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <script>
            new Splide(".brand_slid", {
            type: "loop",
            perPage: 1,
            perMove: 1,
            drag: "free",
            autoplay: true,
            gap: "1rem",
          }).mount();
        </script>
    </section>
    <!-- -/ brand promotion baner -->

    <!-- item heades -->
    <section class="py-2">
        <div class="container">
            <div class="row">
                <div class="col-6 col-sm-3 p-1">
                    <a class="un-link d-block" href="#"><img class="img-full" src="/img/products heads1.jpg"
                            alt="" /></a>
                </div>
                <div class="col-6 col-sm-3 p-1">
                    <a class="un-link d-block" href="#"><img class="img-full" src="/img/products heads2.jpg"
                            alt="" /></a>
                </div>
                <div class="col-6 col-sm-3 p-1">
                    <a class="un-link d-block" href="#"><img class="img-full" src="/img/products heads3.jpg"
                            alt="" /></a>
                </div>
                <div class="col-6 col-sm-3 p-1">
                    <a class="un-link d-block" href="#"><img class="img-full" src="/img/products heads4.jpg"
                            alt="" /></a>
                </div>
            </div>
        </div>
    </section>
    <!-- item heades -->

    <!-- banar -->
    <section class="py-2">
        <div class="container">
            <a href="" class="baner_img un-link d-block">
                <img class="img-full" src="/img/brand promotion.jpg" alt="promotion" />
            </a>
        </div>
    </section>
    <!-- -/ banar -->

    <!-- best seller -->
    <section class="primary-color py-2">
        <div class="container">
            <div class=" py-1">
                <div class="h1">Best Seller</div>
            </div>

            <div>
                <div class="best_slid splide" aria-label="Splide Basic HTML Example">
                    <div class="splide__track">
                        <ul class="splide__list">

                            <li class="splide__slide center-flex">
                                <livewire:utility.product_card img='/img/product.jpg' name="Bata
                Men's Slip-on Formal Shoe in Black" product_link='#' sales_price='1200' regular_price='1600' brand='Bata' :size="[10,20]" :color="['black','red']" />
                            </li>
                            <li class="splide__slide center-flex">
                                <livewire:utility.product_card img='/img/product.jpg' name="Bata
                Men's Slip-on Formal Shoe in Black" product_link='#' sales_price='1200' regular_price='1600' brand='Bata' :size="[10,20,5]" :color="['black','red','green']" />
                            </li>
                            <li class="splide__slide center-flex">
                                <livewire:utility.product_card img='/img/product.jpg' name="Bata
                Men's Slip-on Formal Shoe in Black" product_link='#' sales_price='1200' regular_price='1600' brand='Bata' :size="[10,20,15]" :color="['black','red','white']" />
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <script>
            new Splide(".best_slid", {
            type: "loop",
            perPage: 3 ,
            perMove: 1,
            drag: "free",
            autoplay: true,
            gap: "1rem",
            breakpoints: {
                576: {
                  perPage: 1,
                },
                769: {
                  perPage: 2,
                },
              },
          }).mount();
        </script>
    </section>
    <!-- -/ best seller -->

    <!-- new aribal -->
    <section class="primary-color py-3">
        <div class="container">
            <div class=" py-1">
                <div class="h1">Just Landed</div>
            </div>

            <div class=" py-2 px-1">
                <div class="aribal_categorys">
                    <button class=" btn primary-color kodchasan-medium fs-16 border-1 border-danger shadow">Snakers
                        olk</button>
                    <button
                        class=" btn primary-color kodchasan-medium fs-16 border-1 border-danger shadow">Casuals</button>
                    <button class=" btn primary-color kodchasan-medium fs-16 border-1 border-danger shadow">Laides
                        Flates</button>
                    <button
                        class=" btn primary-color kodchasan-medium fs-16 border-1 border-danger shadow">Sandlas</button>
                    <button
                        class=" btn primary-color kodchasan-medium fs-16 border-1 border-danger shadow">Formals</button>
                    <button
                        class=" btn primary-color kodchasan-medium fs-16 border-1 border-danger shadow">Accessories</button>
                </div>
            </div>

            <div>
                <div class="new_product_slid splide" aria-label="Splide Basic HTML Example">
                    <div class="splide__track">
                        <ul class="splide__list">
                            <li class="splide__slide center-flex">
                                <livewire:utility.product_card img='/img/product.jpg' name="Bata
                Men's Slip-on Formal Shoe in Black" product_link='#' sales_price='1200' regular_price='1600' brand='Bata' :size="[10,20,30]" :color="['black','red','blue']" />
                            </li>
                            <li class="splide__slide center-flex">
                                <livewire:utility.product_card img='/img/product.jpg' name="Bata
                Men's Slip-on Formal Shoe in Black" product_link='#' sales_price='1200' regular_price='1600' brand='Bata' :size="[10,20]" :color="['black','red','white']" />
                            </li>
                            <li class="splide__slide center-flex">
                                <livewire:utility.product_card img='/img/product.jpg' name="Bata
                Men's Slip-on Formal Shoe in Black" product_link='#' sales_price='1200' regular_price='1600' brand='Bata' :size="[10,20]" :color="['black','red']" />
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <script>
            new Splide(".new_product_slid", {
            type: "loop",
            perPage: 3 ,
            perMove: 1,
            drag: "free",
            autoplay: true,
            gap: "1rem",
            breakpoints: {
                576: {
                  perPage: 1,
                },
                769: {
                  perPage: 2,
                },
              },
          }).mount();
        </script>
    </section>
    <!-- -/ new aribal -->

    <!-- collactions -->
    <section class="primary-color py-3">
        <div class="container">
            <div class=" py-1">
                <div class="h1">Best Products</div>
            </div>

            <div class="row g-3">
                <div class=" col-md-6">
                    <livewire:utility.shop_now_card img='/img/cat-3.jpg' head="North Star Curated" desc="Here goes the trendiest lifestyle sneakers to redefine all your moves! Ensuring a look brimming with coolness." link='#' />
                </div>
                <div class=" col-md-6">
                    <livewire:utility.shop_now_card img='/img/cat-3.jpg' head="North Star Curated" desc="Here goes the trendiest lifestyle sneakers to redefine all your moves! Ensuring a look brimming with coolness." link='#' />
                </div>
            </div>

        </div>
    </section>
    <!-- -/ collactions -->

    

</main>

<style>
    .brand_carosel {
        height: 100vh;
        max-height: 500px;
        min-height: 300px;
    }

    /* banar */
    .baner_img {
        max-height: 225px;
        min-height: 70px;
    }

    /* -/ banar */

    

    /* new arival */
    .aribal_categorys {
        display: flex;
        flex-flow: nowrap;
        overflow-x: scroll;
        gap: 10px;
        justify-content: center;
        align-items: center;

    }

    /* -/ new arival */

    /* collections */
    .collection_content {

        transform: translateY(-30px);
    }

    /* -/ collections */
</style>