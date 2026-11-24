<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\post;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new
#[Layout('layouts::admin')]
class extends Component
{

    public $search;
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    public function delete_post($uid){
        if ($post = post::where('uuid',$uid)->first()) {
            if ($post->photo && Storage::disk('public')->exists($post->photo)) {
                Storage::disk('public')->delete($post->photo);
            }
            $post->delete();
            $this->dispatch("swal.msg", title: 'Success', message: "Post has been delete successfuly", icon: 'sucess');
        }
    }
    
    public function posts(){
        return post::when($this->search,function($q){
        $q->where('title','like','%'.$this->search.'%');
        $q->orWhere('excerpt','like','%'.$this->search.'%');
        $q->orWhere('content','like','%'.$this->search.'%');
        })
        ->paginate(6);
    }

    
};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Post Category' />
    <!-- -/page title -->

    <div class=" container">
        <div class=" d-flex gap-2">
            <div><a class="btn btn-primary" href="{{route('write.list')}}">Write Post</a></div>

            <div><input wire:model.live.debounce.700ms="search" type="search" class="form-control"></div>
        </div>
    </div>
    
    <div class=" container py-2">
        <div class="row">

            @foreach ($this->posts() as $item)                
                <div class="col-md-4 col-lg-4">
                    <div class="card-body m-auto">
                        <div class="card-img blog_card_img overflow-hidden position-relative">
                            <img class="img-full" src="{{asset('storage/'.$item->photo)}}" alt="">
            
                            <div class="blog_card_meta position-absolute secondary-bg primary-color p-2 kodchasan-regular">
                                <span class="fw-bold fs-18">{{$item->postcategory?->name}}</span>
                                <span class="fs-18">{{Carbon\Carbon::parse($item->created_at)->format('d M Y')}} </span>
                                <span class="fs-18">BY <b>{{$item->user?->name}}</b></span>
                            </div>
                        </div>
            
                        <div class="card-body">
                            <a class="d-block un-link primary-color kodchasan-bold h2" href="#">{{$item->title}}</a>
            
                            <p class="kodchasan-regular fs-18 primary-color">
                                {!! Str::limit($item->content, 210, '...') !!}
                            </p>
                        </div>

                        <div class=" card-footer">
                            <a href="{{route('write.list', $item->uuid)}}" class="btn btn-primary">Edit</a>
                            <a href="{{route('single.post', $item->slug)}}" class="btn btn-primary">View Post</a>
                            <button wire:confirm='Are you sure you want to delete this ?' wire:click="delete_post('{{$item->uuid}}')" class="btn btn-danger">Delete</button>
                        </div>
                        
                    </div>
                </div>
            @endforeach
            
        </div>

        <div class="row">
            <div>{{$this->posts()->links()}}</div>
        </div>

    </div>
    
</section>