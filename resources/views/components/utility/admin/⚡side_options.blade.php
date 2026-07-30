<?php

use Livewire\Component;

new class extends Component
{
    public $title = '';
    public $icon = '';
    public $items = [];

    public function mount($items = []){
        $this->items = $items;        
    }
};
?>

<div>
    <div class=" py-3 kodchasan-bold fs-14 text-center text-white"> {{$title}} </div>
    <div class=" d-flex flex-column gap-3 gap-md-4">
        @if (!empty($items))

        @foreach ($items as $item)
        <div wire:key='{{$loop->index}}'
            class="position-relative position-md-static center-flex flex-column gap-md-2 pointer menu-container">
            <div class=" center-flex flex-column flex-md-row gap-2">
                <div class="side_option_icon">
                    <img class=" img-full" src="/img/icon/{{$item['icon']}}" alt="{{$item['name']}}">
                </div>
                <span class=" kodchasan-regular text-white-50 fs-15">{{$item['name']}}</span>
            </div>
            
            @if (!empty($item['options']))
            <div class="component-items position-absolute position-md-static accent-bg shadow rounded p-2 menu-items">
                <div class="component-links d-flex flex-column gap-1 p-2">

                    
                        @foreach ($item['options'] as $i)
                            @if (Route::has($i[0]))
                                @can($i[2])                                    
                                    <a class=" un-link secondary-color kodchasan-medium fs-18 p-2" href="{{route($i[0])}}"
                                        wire:navigate> {{$i[1]}} </a>
                                @endcan
                            @endif
                        @endforeach
                    

                </div>
            </div>
            @endif

        </div>

        @endforeach

        @endif





    </div>
</div>