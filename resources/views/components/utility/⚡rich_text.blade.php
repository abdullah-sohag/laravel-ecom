<?php

use Livewire\Component;
use Livewire\Attributes\Modelable;

new class extends Component
{
   #[Modelable] 
   public $content = '';

   public function updated(){
    dd('ok');
   }
};
?>

<div>
    <div wire:ignore class="form-group"
        x-data="{
            content: @entangle('content'),
            endpoint:null
        }"
        x-init="
            endpoint = new Quill($refs.quillEditor,{
                theme:'snow'
            });
            endpoint.on('text-change',function(){
                content = endpoint.root.innerHtML
            })
        "
    >
        <div x-ref="quillEditor">{!! $content !!}</div>
    </div>
</div>