<?php

use Livewire\Component;

new class extends Component
{
    public $name = '';
};
?>

<div class="row py-4">
    <div>
        <span class=" kodchasan-regular fs-24 primary-color"> {{$name}} </span>
    </div>
</div>