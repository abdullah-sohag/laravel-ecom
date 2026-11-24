<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use App\Models\Product;

new class extends Component
{
    #[Url(history: true)]
    public $search = '';

    public function searchReset(){
        $this->search = '';
    }

    #[Computed]
    public function result(){
        if (strlen($this->search) > 2) {
            return Product::where('name','like','%'.$this->search.'%')->get();
        
        }else {
            return [];
        }
    }
};
?>

<div>

    <div class="search_input_box">
        <input wire:model.live="search" type="search" placeholder="search" class="w-100 p-2 fs-16 kodchasan-regular" />
        <span wire:click='searchReset' onclick="searchBox()" id="searchExit"
            class="d-inline-block icon_holdr pointer position-absolute">
            <svg width="100%" height="100%" fill="currentColor" class="bi bi-x" viewBox="0 0 16 16">
                <path
                    d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708">
                </path>
            </svg>
        </span>
    </div>


    <div wire:island class="search_results p-1">
        
        <div wire:loading>
            Searching...
        </div>

        @foreach ($this->result() as $item)
        <div wire:key="{{$item->id}}" class="single_result d-flex align-items-center gap-2 p-1 shadow">
            <div class="result_img">
                <img src="{{asset('storage/'.$item->img)}}" alt="result" class="img-full" />
            </div>
            <div class="result_head">
                <a class="un-link text-dark kodchasan-medium fs-18"
                    href="{{route('product.details',$item->slug)}}">{{$item->name}}</a>
            </div>
        </div>
        @endforeach

        
    </div>
</div>