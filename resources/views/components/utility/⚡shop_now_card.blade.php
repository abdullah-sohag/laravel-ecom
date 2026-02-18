<?php

use Livewire\Component;

new class extends Component
{
    public $img='';
    public $head='';
    public $desc='';
    public $link='';
};
?>

<div class="collection_card">
    <div class="collection_imag">
        <img class=" img-full" src="{{$img}}" alt="">
    </div>
    <div class=" center-flex p-4">
        <div class="collection_content text-center p-4 secondary-bg shadow">
            <div class=" h1 kodchasan-regular primary-color text-uppercase text-center">{{$head}}</div>
            <p class=" fs-18 kodchasan-regular text-center primary-color">{{$desc}}</p>
            <a class="btn primary-color px-3 py-2 border-1 border-info" href="{{$link}}">Shop Now</a>
        </div>
    </div>
</div>