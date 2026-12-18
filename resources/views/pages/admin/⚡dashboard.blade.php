<?php
use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\order;

new
#[Layout('layouts::admin')]
 class extends Component
{
    public $todayTotalSale, $weeklyTotalSale, $monthlyTotalSale, $yearlyTotalSale, $pendingItems, $processingItem, $shippedItem, $deliveredItem, $canceledItem;
    public function mount(){
        $this->todayTotalSale = order::where('status', 'delivered')->whereDate('created_at', today())->sum('total');
        $this->weeklyTotalSale = order::where('status', 'delivered')->where('created_at','>=', now()->startOfWeek())->where('created_at','<', now()->startOfWeek()->addWeek())->sum('total');
        $this->monthlyTotalSale = order::where('status', 'delivered')->where('created_at','>=', now()->startOfMonth())->where('created_at','<', now()->startOfMonth()->addMonth())->sum('total');
        $this->yearlyTotalSale = order::where('status', 'delivered')->where('created_at','>=', now()->startOfYear())->where('created_at','<', now()->startOfYear()->addYear())->sum('total');

        $this->pendingItems = order::where('status', 'pending')->count();
        $this->processingItem = order::where('status', 'processing')->count();
        $this->shippedItem = order::where('status', 'shipped')->count();
        $this->deliveredItem = order::where('status', 'delivered')->count();
        $this->canceledItem = order::where('status', 'canceled')->count();

        // dd($this->pendingItems);
    }
};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Dashboard' />
    <!-- -/page title -->

    <!-- content indicator -->
    <div class="row g-2 p-2">
        <div class="col-md-6 col-xl-3">
            <div
                class=" d-flex justify-content-between align-items-center p-3 shadow rounded border-start border-4 border-primary bg-light">
                <div class=" d-flex flex-column">
                    <span class=" kodchasan-semibold text-primary fs-16">Today Sales</span>
                    <span class=" kodchasan-bold fs-24">Tk {{$todayTotalSale}}</span>
                </div>
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 512 512"
                        style="fill:rgb(121, 115, 115);">
                        <path
                            d="M480,128a64,64,0,0,0-64-64H400V48.45c0-8.61-6.62-16-15.23-16.43A16,16,0,0,0,368,48V64H144V48.45c0-8.61-6.62-16-15.23-16.43A16,16,0,0,0,112,48V64H96a64,64,0,0,0-64,64v12a4,4,0,0,0,4,4H476a4,4,0,0,0,4-4Z" />
                        <path
                            d="M32,416a64,64,0,0,0,64,64H416a64,64,0,0,0,64-64V179a3,3,0,0,0-3-3H35a3,3,0,0,0-3,3ZM376,208a24,24,0,1,1-24,24A24,24,0,0,1,376,208Zm0,80a24,24,0,1,1-24,24A24,24,0,0,1,376,288Zm-80-80a24,24,0,1,1-24,24A24,24,0,0,1,296,208Zm0,80a24,24,0,1,1-24,24A24,24,0,0,1,296,288Zm0,80a24,24,0,1,1-24,24A24,24,0,0,1,296,368Zm-80-80a24,24,0,1,1-24,24A24,24,0,0,1,216,288Zm0,80a24,24,0,1,1-24,24A24,24,0,0,1,216,368Zm-80-80a24,24,0,1,1-24,24A24,24,0,0,1,136,288Zm0,80a24,24,0,1,1-24,24A24,24,0,0,1,136,368Z" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div
                class=" d-flex justify-content-between align-items-center p-3 shadow rounded border-start border-4 border-secondary bg-light">
                <div class=" d-flex flex-column">
                    <span class=" kodchasan-semibold text-secondary fs-16">Weekly Sales</span>
                    <span class=" kodchasan-bold fs-24">Tk {{$weeklyTotalSale}}</span>
                </div>
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 288 512"
                        style="fill: gray;">
                        <!-- Font Awesome Free 5.15.4 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) -->
                        <path
                            d="M209.2 233.4l-108-31.6C88.7 198.2 80 186.5 80 173.5c0-16.3 13.2-29.5 29.5-29.5h66.3c12.2 0 24.2 3.7 34.2 10.5 6.1 4.1 14.3 3.1 19.5-2l34.8-34c7.1-6.9 6.1-18.4-1.8-24.5C238 74.8 207.4 64.1 176 64V16c0-8.8-7.2-16-16-16h-32c-8.8 0-16 7.2-16 16v48h-2.5C45.8 64-5.4 118.7.5 183.6c4.2 46.1 39.4 83.6 83.8 96.6l102.5 30c12.5 3.7 21.2 15.3 21.2 28.3 0 16.3-13.2 29.5-29.5 29.5h-66.3C100 368 88 364.3 78 357.5c-6.1-4.1-14.3-3.1-19.5 2l-34.8 34c-7.1 6.9-6.1 18.4 1.8 24.5 24.5 19.2 55.1 29.9 86.5 30v48c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16v-48.2c46.6-.9 90.3-28.6 105.7-72.7 21.5-61.6-14.6-124.8-72.5-141.7z" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div
                class=" d-flex justify-content-between align-items-center p-3 shadow rounded border-start border-4 border-success bg-light">
                <div class=" d-flex flex-column">
                    <span class=" kodchasan-semibold text-success fs-16">Monthly Sales</span>
                    <span class=" kodchasan-bold fs-24">TK {{$monthlyTotalSale}}</span>
                </div>
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 512 512"
                        style="fill:rgb(121, 115, 115);">
                        <!-- Font Awesome Free 5.15.4 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) -->
                        <path
                            d="M139.61 35.5a12 12 0 0 0-17 0L58.93 98.81l-22.7-22.12a12 12 0 0 0-17 0L3.53 92.41a12 12 0 0 0 0 17l47.59 47.4a12.78 12.78 0 0 0 17.61 0l15.59-15.62L156.52 69a12.09 12.09 0 0 0 .09-17zm0 159.19a12 12 0 0 0-17 0l-63.68 63.72-22.7-22.1a12 12 0 0 0-17 0L3.53 252a12 12 0 0 0 0 17L51 316.5a12.77 12.77 0 0 0 17.6 0l15.7-15.69 72.2-72.22a12 12 0 0 0 .09-16.9zM64 368c-26.49 0-48.59 21.5-48.59 48S37.53 464 64 464a48 48 0 0 0 0-96zm432 16H208a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h288a16 16 0 0 0 16-16v-32a16 16 0 0 0-16-16zm0-320H208a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h288a16 16 0 0 0 16-16V80a16 16 0 0 0-16-16zm0 160H208a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h288a16 16 0 0 0 16-16v-32a16 16 0 0 0-16-16z" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div
                class=" d-flex justify-content-between align-items-center p-3 shadow rounded border-start border-4 border-warning bg-light">
                <div class=" d-flex flex-column">
                    <span class=" kodchasan-semibold text-warning fs-16">Yearly Sales</span>
                    <span class=" kodchasan-bold fs-24">TK {{$yearlyTotalSale}}</span>
                </div>
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 512 512"
                        style="fill:rgb(121, 115, 115);">
                        <path
                            d="M408,48H104a72.08,72.08,0,0,0-72,72V312a72.08,72.08,0,0,0,72,72h24v64a16,16,0,0,0,26.25,12.29L245.74,384H408a72.08,72.08,0,0,0,72-72V120A72.08,72.08,0,0,0,408,48ZM160,248a32,32,0,1,1,32-32A32,32,0,0,1,160,248Zm96,0a32,32,0,1,1,32-32A32,32,0,0,1,256,248Zm96,0a32,32,0,1,1,32-32A32,32,0,0,1,352,248Z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
    <!-- content indicator -->

    <!-- content indicator -->
    <div class="row g-2 p-2">
        <div class="col-md-6 col-xl-3">
            <div
                class=" d-flex justify-content-between align-items-center p-3 shadow rounded border-start border-4 border-primary bg-light">
                <div class=" d-flex flex-column">
                    <span class=" kodchasan-semibold text-primary fs-16">Order complate</span>
                    <span class=" kodchasan-bold fs-24">{{$deliveredItem}}</span>
                </div>
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 512 512"
                        style="fill:rgb(121, 115, 115);">
                        <path
                            d="M480,128a64,64,0,0,0-64-64H400V48.45c0-8.61-6.62-16-15.23-16.43A16,16,0,0,0,368,48V64H144V48.45c0-8.61-6.62-16-15.23-16.43A16,16,0,0,0,112,48V64H96a64,64,0,0,0-64,64v12a4,4,0,0,0,4,4H476a4,4,0,0,0,4-4Z" />
                        <path
                            d="M32,416a64,64,0,0,0,64,64H416a64,64,0,0,0,64-64V179a3,3,0,0,0-3-3H35a3,3,0,0,0-3,3ZM376,208a24,24,0,1,1-24,24A24,24,0,0,1,376,208Zm0,80a24,24,0,1,1-24,24A24,24,0,0,1,376,288Zm-80-80a24,24,0,1,1-24,24A24,24,0,0,1,296,208Zm0,80a24,24,0,1,1-24,24A24,24,0,0,1,296,288Zm0,80a24,24,0,1,1-24,24A24,24,0,0,1,296,368Zm-80-80a24,24,0,1,1-24,24A24,24,0,0,1,216,288Zm0,80a24,24,0,1,1-24,24A24,24,0,0,1,216,368Zm-80-80a24,24,0,1,1-24,24A24,24,0,0,1,136,288Zm0,80a24,24,0,1,1-24,24A24,24,0,0,1,136,368Z" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div
                class=" d-flex justify-content-between align-items-center p-3 shadow rounded border-start border-4 border-secondary bg-light">
                <div class=" d-flex flex-column">
                    <span class=" kodchasan-semibold text-secondary fs-16">Order Pending</span>
                    <span class=" kodchasan-bold fs-24">{{$pendingItems}}</span>
                </div>
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 288 512"
                        style="fill: gray;">
                        <!-- Font Awesome Free 5.15.4 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) -->
                        <path
                            d="M209.2 233.4l-108-31.6C88.7 198.2 80 186.5 80 173.5c0-16.3 13.2-29.5 29.5-29.5h66.3c12.2 0 24.2 3.7 34.2 10.5 6.1 4.1 14.3 3.1 19.5-2l34.8-34c7.1-6.9 6.1-18.4-1.8-24.5C238 74.8 207.4 64.1 176 64V16c0-8.8-7.2-16-16-16h-32c-8.8 0-16 7.2-16 16v48h-2.5C45.8 64-5.4 118.7.5 183.6c4.2 46.1 39.4 83.6 83.8 96.6l102.5 30c12.5 3.7 21.2 15.3 21.2 28.3 0 16.3-13.2 29.5-29.5 29.5h-66.3C100 368 88 364.3 78 357.5c-6.1-4.1-14.3-3.1-19.5 2l-34.8 34c-7.1 6.9-6.1 18.4 1.8 24.5 24.5 19.2 55.1 29.9 86.5 30v48c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16v-48.2c46.6-.9 90.3-28.6 105.7-72.7 21.5-61.6-14.6-124.8-72.5-141.7z" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div
                class=" d-flex justify-content-between align-items-center p-3 shadow rounded border-start border-4 border-success bg-light">
                <div class=" d-flex flex-column">
                    <span class=" kodchasan-semibold text-success fs-16">Order Processing</span>
                    <span class=" kodchasan-bold fs-24">{{$processingItem}}</span>
                </div>
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 512 512"
                        style="fill:rgb(121, 115, 115);">
                        <!-- Font Awesome Free 5.15.4 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) -->
                        <path
                            d="M139.61 35.5a12 12 0 0 0-17 0L58.93 98.81l-22.7-22.12a12 12 0 0 0-17 0L3.53 92.41a12 12 0 0 0 0 17l47.59 47.4a12.78 12.78 0 0 0 17.61 0l15.59-15.62L156.52 69a12.09 12.09 0 0 0 .09-17zm0 159.19a12 12 0 0 0-17 0l-63.68 63.72-22.7-22.1a12 12 0 0 0-17 0L3.53 252a12 12 0 0 0 0 17L51 316.5a12.77 12.77 0 0 0 17.6 0l15.7-15.69 72.2-72.22a12 12 0 0 0 .09-16.9zM64 368c-26.49 0-48.59 21.5-48.59 48S37.53 464 64 464a48 48 0 0 0 0-96zm432 16H208a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h288a16 16 0 0 0 16-16v-32a16 16 0 0 0-16-16zm0-320H208a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h288a16 16 0 0 0 16-16V80a16 16 0 0 0-16-16zm0 160H208a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h288a16 16 0 0 0 16-16v-32a16 16 0 0 0-16-16z" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div
                class=" d-flex justify-content-between align-items-center p-3 shadow rounded border-start border-4 border-warning bg-light">
                <div class=" d-flex flex-column">
                    <span class=" kodchasan-semibold text-warning fs-16">Order Shiped</span>
                    <span class=" kodchasan-bold fs-24">{{$shippedItem}}</span>
                </div>
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 512 512"
                        style="fill:rgb(121, 115, 115);">
                        <path
                            d="M408,48H104a72.08,72.08,0,0,0-72,72V312a72.08,72.08,0,0,0,72,72h24v64a16,16,0,0,0,26.25,12.29L245.74,384H408a72.08,72.08,0,0,0,72-72V120A72.08,72.08,0,0,0,408,48ZM160,248a32,32,0,1,1,32-32A32,32,0,0,1,160,248Zm96,0a32,32,0,1,1,32-32A32,32,0,0,1,256,248Zm96,0a32,32,0,1,1,32-32A32,32,0,0,1,352,248Z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
    <!-- content indicator -->

    <!-- content indicator -->
    <div class="row g-2 p-2">
        <div class="col-md-6 col-xl-3">
            <div
                class=" d-flex justify-content-between align-items-center p-3 shadow rounded border-start border-4 border-primary bg-light">
                <div class=" d-flex flex-column">
                    <span class=" kodchasan-semibold text-primary fs-16">Order Calcle</span>
                    <span class=" kodchasan-bold fs-24">{{$canceledItem}}</span>
                </div>
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 512 512"
                        style="fill:rgb(121, 115, 115);">
                        <path
                            d="M480,128a64,64,0,0,0-64-64H400V48.45c0-8.61-6.62-16-15.23-16.43A16,16,0,0,0,368,48V64H144V48.45c0-8.61-6.62-16-15.23-16.43A16,16,0,0,0,112,48V64H96a64,64,0,0,0-64,64v12a4,4,0,0,0,4,4H476a4,4,0,0,0,4-4Z" />
                        <path
                            d="M32,416a64,64,0,0,0,64,64H416a64,64,0,0,0,64-64V179a3,3,0,0,0-3-3H35a3,3,0,0,0-3,3ZM376,208a24,24,0,1,1-24,24A24,24,0,0,1,376,208Zm0,80a24,24,0,1,1-24,24A24,24,0,0,1,376,288Zm-80-80a24,24,0,1,1-24,24A24,24,0,0,1,296,208Zm0,80a24,24,0,1,1-24,24A24,24,0,0,1,296,288Zm0,80a24,24,0,1,1-24,24A24,24,0,0,1,296,368Zm-80-80a24,24,0,1,1-24,24A24,24,0,0,1,216,288Zm0,80a24,24,0,1,1-24,24A24,24,0,0,1,216,368Zm-80-80a24,24,0,1,1-24,24A24,24,0,0,1,136,288Zm0,80a24,24,0,1,1-24,24A24,24,0,0,1,136,368Z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
    <!-- content indicator -->
    
</section>

