<?php

use Livewire\Component;
use App\Models\post;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use App\Models\tag;
use App\Models\postcategory;

new class extends Component
{

    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    public $tags = [];
    public $category, $search;
    
    

    public function tagsList(){
        return tag::all();
    }

    public function setCategory($id){        
        $this->category = $id;
    }

    public function categorys(){
        return postcategory::when(!$this->category,function($q){
            $q->where('parent_id',null);
        })
        ->when($this->category,function($q){
            $q->where('parent_id',$this->category);
        })
        ->get();
    }

    public function parentList(){
        $list = [];
        $key = true;
        $i=true;
        $stop = false;
        $p;
        while ($key && $this->category) {
        
            if ($i) {
                $q = postcategory::where('id',$this->category)->first();
                $list[] = $q;
                $p = $q->parent_id;
                if (!$p) {
                    $stop = true;
                }
                $i = false;
            } else {
            
                $q = postcategory::where('id',$p)->first();
                $p = $q->parent_id;
                if (!$p) {
                    $stop = true;
                }
                $list[] = $q;
            }
            
            
            if ($stop) {
                $key = false;
            }
        }
        
        return array_reverse($list);
    }

    public function backCategory($id){
        $this->category = $id;
    }

    public function resetCategory(){
        $this->category = '';
    }

    public function allPosts(){
        return post::where('is_active',true)
        ->when($this->search,function($q){
            $q->where('title','like','%'.$this->search.'%');
            $q->orWhere('excerpt','like','%'.$this->search.'%');
            $q->orWhere('content','like','%'.$this->search.'%');
        })
        ->when($this->category,function($q){
            $q->where('postcategory_id',$this->category);
        })
        ->when($this->tags,function($q){
            $q->whereHas('tags',function($p){
                $p->whereIn('tag_id',$this->tags);
                $this->resetPage();
            });
        })
        ->paginate(6);
    }

    
};
?>

<main class="secondary-bg pb-5 pb-lg-0">
    {{-- Title head --}}
    <section class="container-fluid text-center py-5 primary-color">
        <div class="kodchasan-regular h2">Read our blog</div>
        <div class="kodchasan-medium fs-18">Home / Blog</div>
    </section>
    {{-- -/ Title head --}}

    {{-- pined blog --}}
    <livewire:utility.pinposts />
    {{-- -/ pined blog --}}

    {{-- all blogs --}}
    <section class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="row p-2">
                    <div class="col-md-3">
                        <span class="kodchasan-medium h3 primary-color">All Postss</span>
                    </div>
                    <div class="col-md-9">
                        
                    </div>
                </div>
    
                <div class="row">
                    @foreach ($this->allPosts() as $item)                        
                        <div class="col-md-6 col-lg-4">
                            <div class="card-body m-auto">
                                <div class="card-img blog_card_img overflow-hidden position-relative">
                                    <img class="img-full" src="{{asset('storage/'.$item->photo)}}" alt="">
        
                                    <div
                                        class="blog_card_meta position-absolute secondary-bg primary-color p-2 kodchasan-regular">
                                        <span class="fw-bold fs-18">{{$item->postcategory?->name}} </span>
                                        <span class="fs-18">{{Carbon\Carbon::parse($item->created_at)->format('d M Y')}} </span>
                                        <span class="fs-18">BY <b>{{$item->user?->name}}</b></span>
                                    </div>
                                </div>
        
                                <div class="card-body">
                                    <a class="d-block un-link primary-color kodchasan-bold h2" href="{{route('single.post', $item->slug)}}">{{$item->title}}</a>
        
                                    <p class="kodchasan-regular fs-18 primary-color">
                                        {!! Str::limit($item->content, 210, '...') !!}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="row">
                    <div class="col-md-6 col-lg-4">
                        <div>
                            {{$this->allPosts()->links()}}
                        </div>
                    </div>
                </div>
            </div>
    
            <div class="col-md-3">

                <div>
                    <div>
                        <span class="kodchasan-medium h3 primary-color p-2">Search Posts</span>
                    </div>
                    <div>
                        <input wire:model.live.debounce.700ms="search" type="search" class="form-control">
                    </div>
                </div>

                <div>
                    <div>
                        <span class="kodchasan-medium h3 primary-color p-2">Categorys</span>
                    </div>
                    <div>
                        @if (count($this->parentList()))
                            <button wire:click="resetCategory()">Restore</button>
                        @endif
                        @foreach ($this->parentList() as $item)
                            <button wire:click="backCategory({{$item->id}})">{{$item->name}}</button>
                        @endforeach
                    </div>
                    <ul class="list-group mt-2">
                        @foreach ($this->categorys() as $item)
                        <li class="secondary-bg list-group-item">
                                                        
                                <button wire:click="setCategory({{$item->id}})">{{$item->name}}</button>
                            
                            
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <div>
                        <span class="kodchasan-medium h3 primary-color p-2">Tags</span>
                    </div>
                    <ul class="list-group mt-2">
                        @foreach ($this->tagsList() as $item)
                        <li class="secondary-bg list-group-item">
                            <input type="checkbox" value="{{$item->id}}" wire:model.live="tags"> <span>{{$item->name}}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

            </div>
        </div>
    </section>
    {{-- -/ all blogs --}}

    
</main>