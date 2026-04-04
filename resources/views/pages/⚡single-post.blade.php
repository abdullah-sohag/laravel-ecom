<?php

use Livewire\Component;
use App\Models\post;
use App\Models\postcomment;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    public $post, $comment;
    public $popup,$updateId, $replayId;
    
    public function popupAddComment(){
        $this->popup = true;
        $this->updateId = '';
        $this->comment = '';
        $this->replayId = '';
    }
    
    public function hidePopup(){
        $this->popup = false;
        $this->updateId = '';
        $this->comment = '';
        $this->replayId = '';
    }
    public function addComment(){
        $valid_check = Validator::make(
            [
            'comment'=>$this->comment,
            ],
            [
            'comment'=>'required',
            ],
        );
        $valid_check->validate();

        $newComment = new postcomment();
        $newComment->post_id = $this->post->id;
        $newComment->user_id = Auth::user()->id;
        $newComment->comment = $this->comment;
        $newComment->save();
        $this->comment = '';
        $this->popup = false;
        $this->dispatch("swal.alete", title: 'Success', message: "Comments is added successfuly", icon: 'sucess');
    }

    public function editComments($id){
        $this->popup = true;
        $this->updateId = $id;
        $this->comment = postcomment::find($id)->comment;
    }

    public function updateComment(){
        $valid_check = Validator::make(
        [
        'comment'=>$this->comment,
        ],
        [
        'comment'=>'required',
        ],
        );
        $valid_check->validate();

        $comment = postcomment::find($this->updateId);
        $comment->comment = $this->comment;
        $comment->update();

        $this->updateId = '';
        $this->comment = '';
        $this->popup = false;
        $this->dispatch("swal.alete", title: 'Success', message: "Comments is updated successfuly", icon: 'sucess');
    }

    public function deleteComment($id){
        postcomment::find($id)->delete();
        $this->dispatch("swal.alete", title: 'Success', message: "Comments is delete successfuly", icon: 'sucess');
    }

    public function replayPopup($id){
        $this->replayId = $id;
        $this->popup = true;
        $this->updateId = '';
        $this->comment = '';
    }

    public function replayComment(){
        $valid_check = Validator::make(
        [
        'comment'=>$this->comment,
        ],
        [
        'comment'=>'required',
        ],
        );
        $valid_check->validate();

        $comment = new postcomment();
        $comment->post_id = $this->post->id;
        $comment->user_id = Auth::user()->id;
        $comment->postcomment_id = $this->replayId;
        $comment->comment = $this->comment;
        $comment->save();

        $this->comment = '';
        $this->replayId = '';
        $this->popup = false;
        $this->dispatch("swal.alete", title: 'Success', message: "Replay is added successfuly", icon: 'sucess');
    }

    public function comments(){
        return postcomment::where('is_active',true)
        ->where('post_id',$this->post->id)
        ->where('postcomment_id',null)
        ->orderBy('created_at','DESC')
        ->paginate(4);
    }

    public function posts(){
        return post::orderBy('created_at','DESC')->limit(3)->get();
    }

    public function mount($slug){
        
        if (!$this->post = post::where('slug',$slug)->first()) {
            return redirect($slug);
        }

        // dd($this->post->postComents);
    }
};
?>

<main class=" secondary-bg pb-5 pb-lg-0 position-relative">

    @push('meta_tags')
        <meta property="og:title" content="{{$post->title}}" > 
        <meta property="og:description" content="{{ Str::limit($post->excerpt, 150) }}" > 
        <meta property="og:image" content="{{route('img',$post->photo)}}" > 
        <meta property="og:url" content="{{request()->fullUrl()}}" > 
        <meta property="og:type" content="article" > 

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{$post->title}}">
        <meta name="twitter:description" content="{{ Str::limit($post->excerpt, 150) }}">
        <meta name="twitter:image" content="{{route('img',$post->photo)}}">
    @endpush

    <!-- blog section one -->
    <section class=" container-fluid text-center py-5 primary-color">
        <div class=" kodchasan-regular h2">Blog detail</div>
        <div class=" kodchasan-medium fs-18">Home / Blog / Blog Single</div>
    </section>
    <!-- -/ blog section one -->



    <!-- blog section three -->
    <section class=" container py-4">


        <div class="row justify-content-center">

            <div class="col-md-9">

                <!-- post area -->
                <div class="card-body m-auto">

                    <div class="card-img blog_card_img overflow-hidden position-relative">
                        <img class=" img-full" src="{{route('img',$post->photo)}}" alt="">

                        <div class="blog_card_meta position-absolute secondary-bg primary-color p-2 kodchasan-regular">
                            <span class=" fw-bold fs-19">{{$post->postcategory?->name}} </span>
                            <span class=" fs-19">{{Carbon\Carbon::parse($post->created_at)->format('d M Y')}} </span>
                            <span class=" fs-19">BY <b>{{$post->user?->name}}</b></span>
                        </div>
                    </div>

                    <div class=" card-body">
                        <div>
                            @foreach ($post->tags->pluck('name')->toArray() as $item)
                                <span>{{$item}} </span>
                            @endforeach
                        </div>
                        <div class="primary-color kodchasan-bold h1" href="#">{{$post->title}}</div>

                        <div class="kodchasan-regular fs-20 primary-color">
                            {!! $post->content !!}
                        </div>
                        
                    </div>

                    <div class=" card-footer d-flex justify-content-between align-items-center px-3">

                        <div class=" btn m-2">
                            <span class="post_previous_icon d-inline-block">
                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                    viewBox="0 0 512 512">
                                    <title>ionicons-v5-a</title>
                                    <polyline points="244 400 100 256 244 112"
                                        style="fill:none;stroke:var(--primary-color);stroke-linecap:round;stroke-linejoin:round;stroke-width:48px">
                                    </polyline>
                                    <line x1="120" y1="256" x2="412" y2="256"
                                        style="fill:none;stroke:var(--primary-color);stroke-linecap:round;stroke-linejoin:round;stroke-width:48px">
                                    </line>
                                </svg>
                            </span>
                            <span>Previus Post</span>
                        </div>

                        <div class=" btn m-2">
                            <span>Next Post</span>
                            <span class="post_previous_icon d-inline-block">
                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                    viewBox="0 0 512 512">
                                    <title>ionicons-v5-a</title>
                                    <polyline points="268 112 412 256 268 400"
                                        style="fill:none;stroke:var(--primary-color);stroke-linecap:round;stroke-linejoin:round;stroke-width:48px">
                                    </polyline>
                                    <line x1="392" y1="256" x2="100" y2="256"
                                        style="fill:none;stroke:var(--primary-color);stroke-linecap:round;stroke-linejoin:round;stroke-width:48px">
                                    </line>
                                </svg>
                            </span>
                        </div>
                    </div>

                    <div>
                        <button wire:click="popupAddComment" class=" btn-primary">Add Comment</button>
                    </div>

                </div>
                <!-- -/ post area -->

                <!-- comments area -->
                <div>

                    

                    <div class=" kodchasan-bold h2 primary-color"> <span>23</span> comments</div>

                    <div class=" d-flex flex-column gap-5">

                        @foreach ($this->comments() as $item)                            
                            <div class="comments">

                                <div class="single_comment d-flex gap-2">

                                    <div class="abater review_avatar overflow-hidden rounded-circle">
                                        @if ($item->user?->image)                                            
                                            <img class=" img-full" src="{{route('img',$item->user?->image)}}" alt="">
                                        @else                                            
                                            <img class=" img-full" src="/img/undraw_profile.svg" alt="">
                                        @endif
                                    </div>

                                    <div class="content w-mx-contant">
                                        <div class=" primary-color h5 kodchasan-medium">{{$item->user?->name}}</div>

                                        <p class=" kodchasan-regular primary-color fs-16">{{$item->comment}}</p>
                                        <div>
                                            <div>
                                                <button wire:click="editComments({{$item->id}})">edit</button>
                                                <button wire:click="deleteComment({{$item->id}})">delete</button>
                                            </div>
                                            <button wire:click="replayPopup({{$item->id}})">Replay</button>
                                        </div>
                                    </div>

                                </div>

                                <div class="replay_comments ms-4 ps-2 my-2 d-flex flex-column gap-2">
                                    @foreach ($item->replay as $replay)                                        
                                        <div class="single_comment d-flex gap-2">

                                            <div class="abater review_avatar overflow-hidden rounded-circle">
                                                @if ($replay->user?->image)
                                                    <img class=" img-full" src="{{route('img',$replay->user?->image)}}" alt="">
                                                @else                                                    
                                                    <img class=" img-full" src="/img/undraw_profile.svg" alt="">
                                                @endif
                                            </div>

                                            <div class="content w-mx-contant">
                                                <div class=" primary-color h5 kodchasan-medium">{{$replay->user?->name}}</div>

                                                <p class=" kodchasan-regular primary-color fs-16">{{$replay->comment}}</p>
                                                
                                                <div>
                                                    <div>
                                                        <button wire:click="editComments({{$replay->id}})">edit</button>
                                                        <button wire:click="deleteComment({{$replay->id}})">delete</button>
                                                    </div>
                                                    
                                                </div>
                                            </div>

                                        </div>
                                    @endforeach

                                </div>

                            </div>
                        @endforeach

                        <div>
                            <div class="pagination">
                                {{$this->comments()->links()}}
                            </div>
                        </div>

                    </div>
                </div>
                <!-- -/ comments area -->

            </div>

            <div class="col-md-3">


                <div class=" mt-2">
                    <p class=" pb-2 m-0 kodchasan-medium h3 primary-color">Categories</p>
                
                    <div class="related-posts mt-1">
                        @foreach ($this->posts() as $item)                            
                            <a href="{{route('single.post', $item->slug)}}" class=" d-flex a-link gap-3 my-1">
                    
                                <div class="r-post-img">
                                    <img src="{{route('img',$item->photo)}}" alt="" class=" img-full">
                                </div>
                    
                                <div class="r-post-content">
                                    <p class=" m-0 p-0 kodchasan-medium primary-color fs-15">{{ Str::limit($item->title, 50, '...') }}</p>
                                    <span class=" kodchasan-regular primary-color fs-14">{{Carbon\Carbon::parse($item->created_at)->format('d M Y')}}</span>
                                </div>
                            </a>                        
                        @endforeach
                
                    </div>
                </div>
            </div>

        </div>

    </section>
    <!-- -/ blog section three -->

    <!-- popup comment -->
    @if ($popup)        
        <div class=" absolute-fite center-flex">
            <div>
                <button wire:click="hidePopup">clncel</button>
                <div>
                    <textarea wire:model.live.blur='comment' cols="50" rows="5"></textarea>

                    @if ($updateId)                        
                        <button wire:click="updateComment" class="btn btn-primary">Update</button>
                    @elseIf($replayId)
                        <button wire:click="replayComment" class="btn btn-primary">Replay</button>
                    @else                        
                        <button wire:click="addComment" class="btn btn-primary">Add</button>
                    @endif

                </div>
            
                @error('comment')
                <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                @enderror
            </div>
        </div>
    @endif
    <!-- -/ popup comment -->


</main>

<style>
    .r-post-img {
    width: 110px;
    height: 73px;
    }
</style>