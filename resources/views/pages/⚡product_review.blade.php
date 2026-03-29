<?php

use Livewire\Component;
use App\Models\Product;
use App\Models\product_review;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    public $product_id, $order_item_id, $rating = [1,2,3,4,5],$ratingCount = 0, $comment, $edit_id;

    public function product(){
        return Product::find($this->product_id);
    }

    public function setRating($r){
        if ($this->ratingCount == $r) {
            $this->ratingCount = 0;
        }else {            
            $this->ratingCount = $r;
        }
    } 
    
    public function submit(){
        $valid_check = Validator::make(
            [
                'comment'=>$this->comment,
            ],
            [
                'comment'=>'required',        
            ]
        );        
        $valid_check->validate();

        $newReview = new product_review();

        $newReview->product_id = $this->product_id;
        $newReview->order_item_id = $this->order_item_id;
        $newReview->user_id = Auth::user()->id;
        $newReview->rating = $this->ratingCount;
        $newReview->comment = $this->comment;
        $newReview->save();

        $this->ratingCount = 0;
        $this->comment = '';
        $this->dispatch("swal.alete", title: 'Success', message: "Review is successfuly submited", icon: 'sucess');

        // return redirect()->route('user.order');
    }

    public function productReviews(){
        return product_review::where('user_id',Auth::user()->id)->where('product_id',$this->product_id)->orderBy('created_at','DESC')->paginate(4);
    }

    public function delete($id){
        product_review::find($id)->delete();
        $this->dispatch("swal.alete", title: 'Success', message: "Review Delete successfuly", icon: 'sucess');
        
    }

    public function edit($id){
        $this->edit_id = $id;
        $editReview = product_review::find($id);
        $this->ratingCount = $editReview->rating;
        $this->comment = $editReview->comment;
        
        
    }

    public function updateCancal(){
        $this->edit_id = '';
        $this->ratingCount = 0;
        $this->comment = '';
    }

    public function update(){
        $valid_check = Validator::make(
        [
        'comment'=>$this->comment,
        ],
        [
        'comment'=>'required',
        ]
        );
        $valid_check->validate();

        if ($this->edit_id) {
            $editReview = product_review::find($this->edit_id);
            $editReview->rating = $this->ratingCount;
            $editReview->comment = $this->comment;
            $editReview->save();
            $this->updateCancal();
            $this->dispatch("swal.alete", title: 'Success', message: "Review Update successfuly", icon: 'sucess');
        }
    }
    
    public function mount($product_id,$order_item_id){
        $this->product_id = $product_id;
        $this->order_item_id = $order_item_id;
    }
};
?>

<main class="secondary-bg pb-5 pb-lg-0 default">

    <!-- page Head -->
    <section class="container-fluid text-center py-5 primary-color">
        <div class="kodchasan-regular h2">Product review</div>
        <div class="kodchasan-medium fs-18">Home / review</div>
    </section>
    <!-- -/ page Head -->

    <section class="container">

        <div class=" d-flex gap-1 align-items-center">
            <div class="product-img">
                <img class="img-full" src="{{route('img',$this->product()?->img)}}" alt="{{$this->product()->name}}">
            </div>
            <div class=" h4">{{$this->product()->name}}</div>
        </div>

        <div class="discription_content disc_hide_content kodchasan-regular fs-18 mt-2">
            <div>
                @foreach ($this->productReviews() as $review)
                <div class=" my-2">
                    <div class=" ms-3 ps-3">
                        <div class=" d-flex">
                            @foreach ($rating as $item)
                            <div>
                                @if ($item <= $review->rating)
                                    <div class="sart_icon d-inline-block">
                                        <svg width="100%" height="100%" viewBox="0 0 512 512">
                                            <path
                                                d="M394,480a16,16,0,0,1-9.39-3L256,383.76,127.39,477a16,16,0,0,1-24.55-18.08L153,310.35,23,221.2A16,16,0,0,1,32,192H192.38l48.4-148.95a16,16,0,0,1,30.44,0l48.4,149H480a16,16,0,0,1,9.05,29.2L359,310.35l50.13,148.53A16,16,0,0,1,394,480Z" />
                                        </svg>
                                    </div>
                                    @else
                                    <div class="sart_icon d-inline-block">
                                        <svg width="100%" height="100%" viewBox="0 0 512 512">
                                            <path d="M480,208H308L256,48,204,208H32l140,96L118,464,256,364,394,464,340,304Z"
                                                style="fill:none;stroke:#000;stroke-linejoin:round;stroke-width:32px" />
                                        </svg>
                                    </div>
                                    @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class=" ms-3 ps-3">
                        <p>{{$review->comment}}</p>
                    </div>
                    <div class=" ms-3 ps-3">
                        <button class="btn btn-danger" wire:click="delete({{$review->id}})">Delete</button>
                        <button class="btn btn-primary" wire:click="edit({{$review->id}})">Edit</button>
                    </div>
                </div>
                @endforeach
            </div>

            <div>
                {{$this->productReviews()->links()}}
            </div>
        </div>

        

        <div>
            <div class=" h3">Rating</div>
            <div class=" d-flex">
                @foreach ($rating as $item)                    
                    <div wire:click="setRating({{$item}})">
                        @if ($item <= $this->ratingCount)
                            <div class="sart_icon d-inline-block pointer">
                                <svg width="100%" height="100%" viewBox="0 0 512 512">
                                    <path
                                        d="M394,480a16,16,0,0,1-9.39-3L256,383.76,127.39,477a16,16,0,0,1-24.55-18.08L153,310.35,23,221.2A16,16,0,0,1,32,192H192.38l48.4-148.95a16,16,0,0,1,30.44,0l48.4,149H480a16,16,0,0,1,9.05,29.2L359,310.35l50.13,148.53A16,16,0,0,1,394,480Z" />
                                </svg>
                            </div>
                        @else                            
                            <div class="sart_icon d-inline-block pointer">
                                <svg  width="100%" height="100%" viewBox="0 0 512 512">                            
                                    <path d="M480,208H308L256,48,204,208H32l140,96L118,464,256,364,394,464,340,304Z"
                                        style="fill:none;stroke:#000;stroke-linejoin:round;stroke-width:32px" />
                                </svg>
                            </div>
                        @endif
                        
                    </div>
                @endforeach
            </div>
        </div>

        <div>
            <div class=" h3">Comment</div>
            <div>
                <textarea wire:model.live.blur='comment' cols="50" rows="5"></textarea>
                @error('comment')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                @enderror
            </div>
        </div>
        <div>
            @if ($edit_id)
                <button wire:click='update' class="btn btn-primary">Update</button>
                <button wire:click='updateCancal' class="btn btn-secondary">Cancal</button>
            @else                
                <button wire:click='submit' class="btn btn-primary">Submit</button>
            @endif
        </div>
    </section>

</main>
