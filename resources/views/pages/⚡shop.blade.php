<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<main class="secondary-bg pb-5 pb-lg-0 default">
    <!-- page Head -->
    <section class="container-fluid text-center py-5 primary-color">
        <div class="kodchasan-regular h2">All Brands</div>
        <div class="kodchasan-medium fs-18">Home / All brands</div>
    </section>
    <!-- -/ page Head -->

    <!-- shop -->
    <section>
        <div class="container">
            <div class="row">
                <!-- shop sideer -->
                <div class="col-md-3">
                    <div class="d-flex flex-column gap-2">
                        <div class="filter_content secondary-bg primary-color shadow">
                            <div
                                class="filter_head d-flex justify-content-between align-items-center border-1 border-bottom border-info">
                                <span class="kodchasan-bold h4">Price range</span>
                                <button onclick="showItem(this)" class="btn primary-color fs-18 fw-bold d-md-none">
                                    <span>+</span>
                                    <span class="d-hide">-</span>
                                </button>
                            </div>

                            <div class="filter_items filters_items_hide d-flex flex-column gap-2">
                                <div class="range-slider">
                                    <div class="range-fill"></div>

                                    <input type="range" class="min-price" value="10" min="10" max="500" step="10" />

                                    <input type="range" class="max-price" value="500" min="10" max="500" step="10" />
                                </div>
                            </div>
                        </div>

                        <div class="filter_content secondary-bg primary-color shadow">
                            <div
                                class="filter_head d-flex justify-content-between align-items-center border-1 border-bottom border-info">
                                <span class="kodchasan-bold h4">Category</span>
                                <button onclick="showItem(this)" class="btn primary-color fs-18 fw-bold d-md-none">
                                    <span>+</span>
                                    <span class="d-hide">-</span>
                                </button>
                            </div>
                            <div class="filter_items filters_items_hide d-flex flex-column gap-2">
                                <div class="d-flex gap-2 kodchasan-semibold">
                                    <input type="radio" name="category" value="all" />
                                    <label for="all" class="fs-16 text-capitalize">all</label>
                                </div>

                                <div class="d-flex gap-2 kodchasan-semibold">
                                    <input type="radio" name="category" value="snakers" />
                                    <label for="snakers" class="fs-16 text-capitalize">snakers</label>
                                </div>

                                <div class="d-flex gap-2 kodchasan-semibold">
                                    <input type="radio" name="category" value="new arrival" />
                                    <label for="new arrival" class="fs-16 text-capitalize">new arrival</label>
                                </div>
                            </div>
                        </div>

                        <div class="filter_content secondary-bg primary-color shadow">
                            <div
                                class="filter_head d-flex justify-content-between align-items-center border-1 border-bottom border-info">
                                <span class="kodchasan-bold h4">Size</span>
                                <button onclick="showItem(this)" class="btn primary-color fs-18 fw-bold d-md-none">
                                    <span>+</span>
                                    <span class="d-hide">-</span>
                                </button>
                            </div>
                            <div class="filter_items filters_items_hide d-flex flex-row flex-wrap gap-3">
                                <div class="d-flex gap-2 kodchasan-semibold">
                                    <input type="radio" name="size" value="0" />
                                    <label for="all" class="fs-16 text-capitalize">all</label>
                                </div>

                                <div class="d-flex gap-2 kodchasan-semibold">
                                    <input type="radio" name="size" value="37" />
                                    <label for="snakers" class="fs-16 text-capitalize">37</label>
                                </div>

                                <div class="d-flex gap-2 kodchasan-semibold">
                                    <input type="radio" name="size" value="38" />
                                    <label for="new arrival" class="fs-16 text-capitalize">38</label>
                                </div>

                                <div class="d-flex gap-2 kodchasan-semibold">
                                    <input type="radio" name="size" value="39" />
                                    <label for="new arrival" class="fs-16 text-capitalize">39</label>
                                </div>

                                <div class="d-flex gap-2 kodchasan-semibold">
                                    <input type="radio" name="size" value="40" />
                                    <label for="new arrival" class="fs-16 text-capitalize">40</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <!-- -/ shop sideer -->

                <!-- shop main -->
                <div class="col-md-9">
                    <div class="row g-1">

                        <div class="col-6 col-md-4 col-xl-3">
                            <livewire:utility.product_card img='/img/product.jpg' name="Bata
                                            Men's Slip-on Formal Shoe in Black" product_link='#' sales_price='1200' regular_price='1600'
                                brand='Bata' :size="[10,20]" :color="['black','red','white']" />
                        </div>

                        <div class="col-6 col-md-4 col-xl-3">
                            <livewire:utility.product_card img='/img/product.jpg' name="Bata
                                            Men's Slip-on Formal Shoe in Black" product_link='#' sales_price='1200' regular_price='1600'
                                brand='Bata' :size="[10,20]" :color="['black','red','white']" />
                        </div>

                        <div class="col-6 col-md-4 col-xl-3">
                            <livewire:utility.product_card img='/img/product.jpg' name="Bata
                Men's Slip-on Formal Shoe in Black" product_link='#' sales_price='1200' regular_price='1600' brand='Bata' :size="[10,20]" :color="['black','red','white']" />
                        </div>

                        <div class="col-6 col-md-4 col-xl-3">
                            <livewire:utility.product_card img='/img/product.jpg' name="Bata
                                            Men's Slip-on Formal Shoe in Black" product_link='#' sales_price='1200' regular_price='1600'
                                brand='Bata' :size="[10,20]" :color="['black','red','white']" />
                        </div>

                    </div>
                </div>
                <!-- -/ shop main -->
            </div>
        </div>
    </section>
    <!-- -/ shop -->   

</main>

<style>
    /* filter */
    .filter_items {
    overflow: hidden;
    }
    
    @media screen and (max-width: 767px) {
    .filters_items_hide {
    height: 0px;
    }
    }
    
    /* price range */
    .range-slider {
    position: relative;
    margin: 50px 0;
    }
    
    .range-fill {
    position: absolute;
    height: 6px;
    background-color: var(--accent-color);
    z-index: 1;
    }
    input[type="range"] {
    -webkit-appearance: none !important;
    width: 100%;
    background-color: transparent;
    position: absolute;
    left: 0;
    }
    input[type="range"]::-webkit-slider-thumb {
    -webkit-appearance: none !important;
    height: 15px;
    width: 15px;
    border-radius: 50%;
    background-color: var(--accent-color);
    cursor: pointer;
    margin-top: -5px;
    position: relative;
    z-index: 1;
    }
    input[type="range"]::-webkit-slider-runnable-track {
    width: 100%;
    height: 5px;
    background-color: white;
    border-radius: 3px;
    border: none;
    }
    /* -/ price range */
    
    /* filter */
</style>

