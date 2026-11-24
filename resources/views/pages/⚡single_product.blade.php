<?php

use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\Product;
use App\Models\Sku;
use App\Models\on_sale;
use App\Models\Product_attribute;
use App\Models\Product_attribute_sku;
use Soap\ShoppingCart\Facades\ShoppingCart;
use Carbon\Carbon;
use App\Models\product_review;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;


new class extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    public Product $product;
    
    public $displayPhoto;
    public $sales_price;
    public $video;
    public $regular_price;
    public $selected_p_attr = [];
    public $product_sku_id = '';
    public $product_sku = '';
    public $product_weight = '';
    public $available = null;
    public $quantity = 1;
    public $whshList = '';
    public $shoppingCart = '';
    public $is_on_sale_date;
    public $is_on_sale_status;
    public $get_sku;

    public $rating = [1,2,3,4,5];

    public function avgRaging(){
        if ($this->product->reviews->count()) {
            return $this->product->reviews->sum('rating')/$this->product->reviews->count();
        } else {   
            return 0;         
        }
        
    }

    public function attributes(){
        $arr = [];
        $attr = Product_attribute::where('product_id',$this->product->id)->get();
        foreach ($attr as $key => $value) {
            $arr[$key]['id'] = $value->id;
            $arr[$key]['name'] = $value->name;
            $arr[$key]['value'] = Product_attribute_sku::where('product_attribute_id',$value->id)->distinct()->pluck('value');
        }
        return $arr;
    }

   public function displayPhotoChange($img){
    $this->displayPhoto = $img;
   }

    public function quantity_plus(){
        if ($this->available != null && $this->available > 0) {
            
            if ($this->available <= $this->quantity) {
                $this->quantity = $this->available;
            } else {
                $this->quantity ++;
            }

            if ($this->shoppingCart) {
                ShoppingCart::update($this->shoppingCart,$this->quantity);
            }
        } elseif ($this->available <= 0) {
            $this->dispatch("swal.msg", title: '!', message: "this is not available", icon: 'warning');
        }
        else {
            $this->dispatch("swal.msg", title: '!', message: "Please select fetures and attributs", icon: 'error');
        }
        
    }

    public function quantity_minus(){
        if ($this->available != null) {
            if ($this->quantity <= 1) {
                $this->quantity = 1;
            } else {
                $this->quantity --;
            }

            if ($this->shoppingCart) {
                ShoppingCart::update($this->shoppingCart,$this->quantity);
            }

        } else {
            $this->dispatch("swal.msg", title: '!', message: "Please select fetures and attributs", icon: 'error');
        }
        
    }

    #[Computed]
    public function skuSelect(){
        if (count($this->attributes()) == count($this->selected_p_attr)) {
            
            $sku = Sku::query();
            foreach ($this->selected_p_attr as $key => $value) {
                $sku->whereHas('product_attribute_sku',function ($q) use ($value){
                    $q->where('product_id',$this->product->id)->where('value',$value);
                });
            }
           $product_attr = $sku->get()->first();
           

           if ($product_attr) {
                $this->product_sku_id = $product_attr?->id;
                $this->product_sku = $product_attr?->SKU;
                $this->product_weight = $product_attr?->weight;
            if ($product_attr?->img) {
                $this->displayPhoto = $product_attr->img;
            }
            $this->regular_price = $product_attr?->regular_price;
            $this->sales_price = $product_attr?->sales_price;
            $this->video = $product_attr?->video;
            $this->available = $product_attr?->quantity;
            
            $hasCart = ShoppingCart::search(function($cartItem,$rowId){return $cartItem->id == $this->product_sku_id;});
            if ($crt_item = $hasCart->first()) {
                $this->shoppingCart = $crt_item->rowId;
                $this->quantity = $crt_item->qty;
            }
            
           } else {
            $this->product_sku_id = '';
            $this->product_sku = '';
            $this->regular_price = '00.0';
            $this->sales_price = '00.0';
            $this->video = '';
            $this->available = null;
            $this->shoppingCart ='';
           }
           
           
        }
    }

    public function add_remove_wishList(){
        $cart = ShoppingCart::instance('wishlist');
        if ($this->whshList) {
        $cart->remove($this->whshList);
        $this->whshList = '';
        } else {
        $cart->add(['id'=>$this->product->id,'name'=>$this->product->name,'price'=>$this->product->product2sku->first()?->regular_price,'sales_price'=>$this->product->product2sku->first()?->sales_price,'qty'=>1]);
        $this->whshList = $cart->search(function($cartItem,$rowId){return $cartItem->id == $this->product->id;})->first()->rowId;
        }
        $this->dispatch('wishlist-counter');
        
    
    }

    public function add_remove_cart(){
        
        if ($this->product_sku_id) {
            if ($this->shoppingCart) {
                ShoppingCart::remove($this->shoppingCart);
                $this->shoppingCart = '';
                $this->dispatch('cart-counter');
            } else {
                ShoppingCart::add(
                    [
                    'id'=>$this->product_sku_id,
                    'name'=>$this->product->name,
                    'qty'=>$this->quantity,
                    'price'=>($this->sales_price > 0 && $this->is_on_sale_date && $this->is_on_sale_status) ? $this->sales_price:$this->regular_price,                    
                    'options'=>['product_id'=>$this->product->id,'slug'=>$this->product->slug,'sku'=>$this->product_sku,'img'=>$this->displayPhoto,'attr'=>$this->selected_p_attr],
                    'weight'=>$this->product_weight
                    
                    ]
                );

                $this->shoppingCart = ShoppingCart::search(function($cartItem,$rowId){return $cartItem->id == $this->product_sku_id;})->first()->rowId;
                $this->dispatch('cart-counter');
            }
        } else {
            $this->dispatch("swal.msg", title: '!', message: "Please select fetures and attributs", icon: 'error');
        }
        
        
        
    }

    public function mount($slug,$p_sku = ''){
        
        $this->product = Product::where('isActive','1')->where('slug',$slug)->first();
        $this->displayPhoto = $this->product->img;
        $this->sales_price = $this->product->product2sku->max('sales_price');
        $this->regular_price = $this->product->product2sku->max('regular_price');

        $sku = Sku::where('product_id',$this->product->id)->get();
        
        $this->get_sku = $sku;
        if (count($sku) == 1) {
            $F_sku = $sku->first();
            $this->product_sku_id = $F_sku?->id;
            $this->product_sku = $F_sku?->SKU;
            $this->product_weight = $F_sku?->weight;
            if ($F_sku?->img) {
                $this->displayPhoto = $F_sku->img;
            }
            $this->regular_price = $F_sku?->regular_price;
            $this->sales_price = $F_sku?->sales_price;
            $this->video = $F_sku?->video;
            $this->available = $F_sku?->quantity;

            $hasCart = ShoppingCart::search(function($cartItem,$rowId){return $cartItem->id == $this->product_sku_id;});
            if ($cart_item = $hasCart->first()) {
                $this->shoppingCart = $cart_item->rowId;
                $this->quantity = $cart_item->qty;
            }
            
        }

        if ($p_sku && $selectedSku = Sku::where('SKU',$p_sku)->first()) {
           $this->product_sku_id = $selectedSku?->id;
           $this->product_sku = $selectedSku?->SKU;
           $this->product_weight = $selectedSku?->weight;
           if ($selectedSku?->img) {
                $this->displayPhoto = $selectedSku->img;
            }
            $this->regular_price = $selectedSku?->regular_price;
            $this->sales_price = $selectedSku?->sales_price;
            $this->video = $selectedSku?->video;
            $this->available = $selectedSku?->quantity;

            $hasCart = ShoppingCart::search(function($cartItem,$rowId){return $cartItem->id == $this->product_sku_id;});
            if ($cart_item = $hasCart->first()) {
                $this->shoppingCart = $cart_item->rowId;
                $this->quantity = $cart_item->qty;
                $this->selected_p_attr = $cart_item->options->attr;
            }
            // dd($selectedSku);
        }

        $on_sale = on_sale::first();
        $this->is_on_sale_date = strtotime($on_sale?->sale_date)>strtotime(Carbon::now());
        $this->is_on_sale_status = $on_sale?->status;

        $cart = ShoppingCart::instance('wishlist');
        $hasItem = $cart->search(function($cartItem,$rowId){return $cartItem->id == $this->product->id;});
        if ($wis_item = $hasItem->first()) {
            $this->whshList = $wis_item->rowId;
        }

    }

    public function orderBtn(){
        if ($this->shoppingCart || count($this->get_sku)==1) {            
            if (count($this->get_sku)==1) {
                    ShoppingCart::add(
                        [
                        'id'=>$this->get_sku->first()->id,
                        'name'=>$this->product->name,
                        'qty'=>$this->quantity,
                        'price'=>($this->get_sku->first()->sales_price > 0 && $this->is_on_sale_date && $this->is_on_sale_status) ?
                        $this->get_sku->first()->sales_price:$this->get_sku->first()->regular_price,
                        'options'=>['product_id'=>$this->product->id,'slug'=>$this->product->slug,'sku'=>$this->get_sku->first()->SKU,'img'=>$this->product->img,'attr'=>[]],
                        'weight'=>$this->get_sku->first()->weight
                        
                        ]
                    );
                }
            return redirect()->route('checkout');
        }
    }

    public function productReviews(){
        return product_review::where('product_id',$this->product->id)->orderBy('created_at','DESC')->paginate(4);
    }
    
};
?>

<main class="secondary-bg pb-5 pb-lg-0 default">
    @push('D_title') - {{$product->name}} @endpush

    @push('meta_tags')
        <meta property="og:title" content="{{$product->name}}">
        <meta property="og:description" content="{{ Str::limit($product->short_description, 150) }}">
        <meta property="og:image" content="{{route('img',$displayPhoto)}}">
        <meta property="og:url" content="{{request()->fullUrl()}}">
        <meta property="og:type" content="article">
        
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{$product->name}}">
        <meta name="twitter:description" content="{{ Str::limit($product->short_description, 150) }}">
        <meta name="twitter:image" content="{{route('img',$displayPhoto)}}">
    @endpush

    @push('scripts') 
        <script>
            
        </script>    
    @endpush

    <!--  product details section -->
    <section class=" py-2 position-relative">
        <div class="container">
            <div class="row">
                <!-- product img -->
                <div class="col-md-5">
                    <!-- display -->
                    <div class="display_contents position-md-relative">
                        <div class="img" id="img">
                            <img id="displayImg" class="img-full" src="{{asset('storage/'.$displayPhoto)}}" alt="{{$displayPhoto}}" />
                        </div>
                        <div class="preview d-md-block" id="preview"></div>
                    </div>
    
                    <!-- -/ display -->
    
                    <!-- product img slide -->
                    @island
                    <div wire:show="{{count($product->product2photos)>0}}" class="mt-2">
                        
                        

                        <div id="swiper_product_img" class="swiper">
                            <!-- Additional required wrapper -->
                            <div class="swiper-wrapper">
                                <!-- Slides -->
                                @foreach ($product->product2photos as $item)
                                <div wire:key='{{$item->id}}' class="swiper-slide center-flex">
                                    <div class="product_img_holde">
                                        <img class="img-full pointer" src="{{asset('storage/'.$item->photo)}}" alt="{{$item->photo}}" />
                                    </div>
                                </div>
                                @endforeach
                        
                            </div>
                            <!-- If we need pagination -->
                            <div id="product_img_swiper_pagination" class="swiper-pagination"></div>
                        
                            <!-- If we need navigation buttons -->
                            <div id="product_img_swiper_button_prev" class="swiper-button-prev"></div>
                            <div id="product_img_swiper_button_next" class="swiper-button-next"></div>
                        
                            <!-- If we need scrollbar -->
                            {{-- <div class="swiper-scrollbar"></div> --}}
                        </div>

                    </div>
                    @endisland
                    <!-- -/ product img slide -->
                </div>
                <!-- product img -->
    
                @push('scripts')
                    <script>

                        const swiper_gellary = new Swiper('#swiper_product_img', {
                        slidesPerView: 3,
                        spaceBetween: 4,
                        speed: 600,
                        centerInsufficientSlides: true,
                        normalizeSlideIndex: false,
                        loop: true,
                        navigation: {
                            nextEl: "#product_img_swiper_button_next",
                            prevEl: "#product_img_swiper_button_prev"
                        },
                        pagination: {
                            el: "#product_img_swiper_pagination",
                            clickable: true
                        },
                        autoplay: {
                            delay: 2800,
                            pauseOnMouseEnter: true
                        },
                        
                    });



                        const img = document.querySelector("#img");
                        
                        const preview = document.querySelector("#preview");
                        
                        let x, y;                    
        
                    img.addEventListener("mouseover", (e) => {
                        x = img.clientWidth / 100;
                        y = img.clientHeight / 100;
                        let el;
                        
                        el = e.srcElement.currentSrc;
                        
                        preview.style.backgroundImage = `url('${el}')`;
                        preview.style.visibility = `visible`;
                        
                    });
        
                    img.addEventListener("mousemove", (e) => {
                        preview.style.width = `${img.clientWidth}px`;
                        preview.style.height = `${img.clientHeight}px`;
                        preview.style.backgroundSize = `${e.target.clientWidth * x}px ${e.target.clientHeight * y}px`;
                        preview.style.backgroundPosition = `-${e.offsetX * x - 10}px -${e.offsetY * y - 10}px`;
                    });
        
                    img.addEventListener("mouseout", (e) => {
                        preview.style.visibility = `hidden`;
                        preview.style.backgroundImage = `none`;
                    });
        
                    

                    document.addEventListener('livewire:navigated',()=>{
                        
                        })

        
                    let clickedImg = document.querySelectorAll(".product_img_holde");
                    clickedImg.forEach((e) => {
                        e.children[0].addEventListener("click", (f) => {
                        document.querySelector("#displayImg").src = f.target.src;
                        });
                    });

                    </script>
                @endpush
                
                <!-- pridct details -->
                <div class="col-md-7">
                    <div>
                        <div>
                            <div class=" d-flex align-items-center gap-3">
                                <h2 class="h1 kodchasan-bold text-uppercase primary-color">
                                    {{$product->name}}
                                </h2>
                                @if ($this->video)
                                    <div>
                                        <button onclick="playVideo()" id="video_btn" data-src="https://www.youtube.com/embed/{{$this->video}}?autoplay=1&mute=1" class="btn p-0 d-inline-block vp_btn"> <img class=" img-full" src="/img/icon/play-button.png" alt=""> </button>
                                        @push('scripts')
                                            <script>
                                                const video_btn = document.querySelector('#video_btn');
                                                const video_popup = document.querySelector('#video_popup');
                                                const product_vedio = document.querySelector('#product_vedio');
                                                const play_src = video_btn.dataset.src;
                                                
                                                function playVideo(){
                                                    video_popup.classList.remove('d-none')
                                                    product_vedio.src = play_src;
                                                }

                                                function closeVideo(){
                                                    video_popup.classList.add('d-none')
                                                    product_vedio.src = ''
                                                }
                                            </script>
                                        @endpush
                                    </div>
                                @endif
                            </div>
                            @if ($this->avgRaging())                                
                                <div>
                                    <div class=" d-flex">
                                        @foreach ($rating as $item)
                                        <div>
                                            @if ($item <= $this->avgRaging())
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

                                    <p>({{$product->reviews->count()}}) review</p>
                                </div>
                            @endif

                        </div>
                        <div class="my-1">
                            <table class="primary-color tab-content table w-75">
                                <tr>
                                    <th class="primary-color kodchasan-bole fs-18">
                                        Brand :
                                    </th>
                                    <td class="primary-color kodchasan-regular fs-18">
                                        {{$product?->brand?->brand}}
                                    </td>
                                </tr>
                                
                                <tr>
                                    <th class="primary-color kodchasan-bold fs-18">
                                        Product Code :
                                    </th>
                                    <td class="primary-color kodchasan-regular fs-18">
                                        {{$this->product_sku}}
                                    </td>
                                </tr>
                                <tr>
                                    <th class="primary-color kodchasan-bold fs-18">
                                        Availability :
                                    </th>
                                    <td class="primary-color kodchasan-regular fs-18">
                                        @if ($this->available>= 11)
                                            Abailable
                                        @elseif($this->available <= 10 && $this->available > 1)
                                            Limited Stock
                                        @elseif($this->available < 1 && $this->available != null)
                                            Out of stock
                                        @elseif($this->available == null)
                                        --
                                        @endif
                                    </td>
                                </tr>
                                @if ($this->product_weight)
                                    <tr>
                                        <th class="primary-color kodchasan-bole fs-18">
                                            Weight :
                                        </th>
                                        <td class="primary-color kodchasan-regular fs-18">
                                            {{$this->product_weight}} KG
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </div>
    
                        @if ($this->product?->product2sku->count()==1)
                            @if ($this->product?->product2sku->first()->sales_price > 0 && $this->is_on_sale_date && $this->is_on_sale_status)
                                <div class="d-flex gap-3 my-1">
                                    <span class="kodchasan-semibold h2 text-decoration-line-through amount primary-color">
                                        {{$this->product?->product2sku->first()->regular_price}}</span>
                                    <span class="kodchasan-bold h2 amount primary-color">{{$this->product?->product2sku->first()->sales_price}}</span>
                                </div>
                            @else
                                <div class="d-flex gap-3 my-1">
                                    <span class="kodchasan-bold h2 amount primary-color">{{$this->product?->product2sku->first()->regular_price}}</span>
                                </div>
                            @endif
                            
                        @else
                            @if ($this->product_sku)
                                @if ($this->sales_price > 0 && $this->is_on_sale_date && $this->is_on_sale_status)
                                    <div class="d-flex gap-3 my-1">
                                        <span class="kodchasan-semibold h2 text-decoration-line-through amount primary-color">
                                            {{$this->regular_price}}</span>
                                        <span class="kodchasan-bold h2 amount primary-color">{{$this->sales_price}}</span>
                                    </div>
                                @else
                                    <div class="d-flex gap-3 my-1">
                                         <span class="kodchasan-bold h2 amount primary-color">{{$this->regular_price}}</span>
                                    </div>
                                @endif
                                
                            @else
                                @if ($this->product?->product2sku->max('sales_price') > 0 && $this->is_on_sale_date && $this->is_on_sale_status)
                                    <div class="d-flex gap-3 my-1">
                                        <span class="kodchasan-semibold h2 text-decoration-line-through amount primary-color">
                                            {{$this->product?->product2sku->min('regular_price')}} -
                                            {{$this->product?->product2sku->max('regular_price')}}</span>
                                        <span class="kodchasan-bold h2 amount primary-color">{{$this->product?->product2sku->min('sales_price')}} -
                                            {{$this->product?->product2sku->max('sales_price')}}</span>
                                    </div>
                                @else
                                    <span class="kodchasan-bold h2 amount primary-color">{{$this->product?->product2sku->min('regular_price')}} -
                                        {{$this->product?->product2sku->max('regular_price')}}</span>
                                @endif
                                
                            @endif
                        @endif

                        <div>
                            <p class="kodchasan-regular fs-18 primary-color"> {{$product->short_description}} </p>
                        </div>
    
                        <div class="my-1">
                            <ul>
                                <li class="kodchasan-semibold fs-16 text-danger">
                                    PLEASE CHECK THE PRODUCT INFRONT OF DELIVERY MAN
                                </li>
                                <li class="kodchasan-semibold fs-16 text-danger">
                                    Offer is only valid at batabd.com
                                </li>
                                <li class="kodchasan-semibold fs-16 primary-color">FREE SHIPPING</li>
                            </ul>
                        </div>
                        
                        @foreach ($this->attributes() as $attr)
                            
                            @if ($attr['name'] == 'color')
                            
                                <div wire:key="{{$attr['id']}}" class="my-2">
                                    <div class="h3 kodchasan-medium primary-color">Color <span>*</span></div>
                                    <div class="d-flex gap-2">
                                        @foreach ($attr['value'] as $itemValue)
                                        
                                        <div>
                                            <input wire:click='skuSelect' wire:model.live="selected_p_attr.{{$attr['name']}}" value="{{$itemValue}}" class=" pointer" type="radio" name="p_attr_{{$attr['id']}}" >
                                            <label> <span class=" text-capitalize primary-color kodchasan-regular">{{$itemValue}}</span> <span style="background-color: {{$itemValue}};" class="border border-1 border-dark d-inline-block color_bar"></span></label>
                                        </div>
                                        
                                        @endforeach
                                
                                    </div>
                                </div>
                            
                            @else

                            <div wire:key="{{$attr['id']}}" class="my-2">
                                <div class="h3 kodchasan-medium primary-color">{{$attr['name']}} <span>*</span></div>
                            
                                <div class="d-flex gap-2">
                                    @foreach ($attr['value'] as $itemValue)
                                    <div wire:key="{{$loop->index}}">
                                        <input wire:click='skuSelect' wire:model.live="selected_p_attr.{{$attr['name']}}" value="{{$itemValue}}" class=" pointer" type="radio" name="p_attr_{{$attr['id']}}">
                                        <label class=" text-uppercase primary-color kodchasan-regular">{{$itemValue}}</label>
                                    </div>
                                    @endforeach
                            
                                </div>
                            </div>
                            @endif

                            
                        @endforeach
                        
    
                        
    
                        <div class="my-2">
                            <div class="h3 kodchasan-medium primary-color">Quantity <span>*</span></div>
                            <div class="d-flex gap-2 d-flex gap-3">
                                <button wire:click="quantity_minus" class="btn pointer fs-18 fw-bold primary-color border border-1 border-info">
                                    -
                                </button>
                                <span class="fs-18 fw-bold p-2 primary-color">{{$this->quantity}}</span>
                                <button wire:click="quantity_plus" class="btn pointer fs-18 fw-bold primary-color border border-1 border-info">
                                    +
                                </button>
                            </div>
    
                            <div class="d-flex gap-2 kodchasan-regular fs-18 mt-2 primary-color">
                                <span>Subtotal:</span>

                                @if ($this->available)
                                    @if ($this->sales_price > 0 && $this->is_on_sale_date && $this->is_on_sale_status)
                                    <b>{{$this->sales_price * $this->quantity}}</b>
                                    @else
                                    <b>{{$this->regular_price * $this->quantity}}</b>
                                    @endif
                                @endif
                                
                                
                            </div>
                        </div>
    
                        <div class="my-2">
                            <div class="d-flex gap-2 align-items-center gap-3">
                                <button wire:click='add_remove_cart' class="btn kodchasan-medium primary-bg secondary-color fs-16">
                                    @if ($this->shoppingCart)
                                        Remove to Cart
                                    @else                                        
                                        Add to Cart
                                    @endif
                                </button>
    
                                <button wire:click='add_remove_wishList' class="add_to_favorite_btn btn p-0 primary-bg">
                                    @if ($this->whshList)
                                        <svg width="100%" height="100%" viewBox="0 0 512 512">
                                            <path
                                                d="M352.92,80C288,80,256,144,256,144s-32-64-96.92-64C106.32,80,64.54,124.14,64,176.81c-1.1,109.33,86.73,187.08,183,252.42a16,16,0,0,0,18,0c96.26-65.34,184.09-143.09,183-252.42C447.46,124.14,405.68,80,352.92,80Z"
                                                style="
                                                                                        fill: var(--accent-color);
                                                                                        stroke: var(--accent-color);
                                                                                        stroke-linecap: round;
                                                                                        stroke-linejoin: round;
                                                                                        stroke-width: 32px;
                                                                                        ">
                                            </path>
                                        </svg>
                                    @else
                                        <svg width="100%" height="100%" viewBox="0 0 512 512">
                                            <path
                                                d="M352.92,80C288,80,256,144,256,144s-32-64-96.92-64C106.32,80,64.54,124.14,64,176.81c-1.1,109.33,86.73,187.08,183,252.42a16,16,0,0,0,18,0c96.26-65.34,184.09-143.09,183-252.42C447.46,124.14,405.68,80,352.92,80Z"
                                                style="
                                                                                        fill: none;
                                                                                        stroke: var(--accent-color);
                                                                                        stroke-linecap: round;
                                                                                        stroke-linejoin: round;
                                                                                        stroke-width: 32px;
                                                                                        ">
                                            </path>
                                        </svg>
                                    @endif
                                    
                                </button>
                            </div>
    
                            @if (count($this->get_sku)==1 || $this->shoppingCart)
                                @if ($this->available != null && $this->available > 0)                                    
                                    <div class="my-3">
                                        <button wire:click='orderBtn' class="btn primary-bg secondary-color kodchasan-bold fs-16 px-4">
                                        Buy Now
                                    </button>
                                @endif
                            </div>
                            @endif

                            <div>
                                <div class="kodchasan-medium fs-28 primary-color">Share Now</div>
                                @php
                                 $shareUrlSocial = urlencode(request()->fullUrl());
                                 $shareTitleSocial = urlencode($product->name);
                                @endphp
                                <div class=" d-flex align-items-center gap-3">
                             
                                    <a class=" d-inline-block un-link share_btn" href="https://www.facebook.com/sharer/sharer.php?u={{$shareUrlSocial}}" target="_blank">
                                        <svg width="100%" height="100%" viewBox="0 0 512 512">
                                            <path 
                                                style="
                                                                                                                                fill: none;
                                                                                                                                stroke: var(--accent-color);
                                                                                                                                stroke-linecap: round;
                                                                                                                                stroke-linejoin: round;
                                                                                                                                stroke-width: 32px;
                                                                                                                                "

                                                d="M504 256C504 119 393 8 256 8S8 119 8 256c0 123.78 90.69 226.38 209.25 245V327.69h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48 27.14 0 55.52 4.84 55.52 4.84v61h-31.28c-30.8 0-40.41 19.12-40.41 38.73V256h68.78l-11 71.69h-57.78V501C413.31 482.38 504 379.78 504 256z" />
                                        </svg>
                                    </a>

                                    <a class=" d-inline-block un-link share_btn" href="https://twitter.com/intent/tweet?url={{$shareUrlSocial}}&text={{$shareTitleSocial}}" target="_blank">
                                        <svg width="100%" height="100%" viewBox="0 0 512 512">
                                            
                                            <path
                                                style="
                                                                                                                                fill: none;
                                                                                                                                stroke: var(--accent-color);
                                                                                                                                stroke-linecap: round;
                                                                                                                                stroke-linejoin: round;
                                                                                                                                stroke-width: 32px;
                                                                                                                                "
                                                d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z" />
                                        </svg>
                                    </a>

                                    <a class=" d-inline-block un-link share_btn" href="https://linkedin.com{{$shareUrlSocial}}" target="_blank">
                                        <svg width="100%" height="100%" viewBox="0 0 448 512">
                                            <path
                                                style="
                                                                                                                                fill: none;
                                                                                                                                stroke: var(--accent-color);
                                                                                                                                stroke-linecap: round;
                                                                                                                                stroke-linejoin: round;
                                                                                                                                stroke-width: 32px;
                                                                                                                                "
                                                d="M416 32H31.9C14.3 32 0 46.5 0 64.3v383.4C0 465.5 14.3 480 31.9 480H416c17.6 0 32-14.5 32-32.3V64.3c0-17.8-14.4-32.3-32-32.3zM135.4 416H69V202.2h66.5V416zm-33.2-243c-21.3 0-38.5-17.3-38.5-38.5S80.9 96 102.2 96c21.2 0 38.5 17.3 38.5 38.5 0 21.3-17.2 38.5-38.5 38.5zm282.1 243h-66.4V312c0-24.8-.5-56.7-34.5-56.7-34.6 0-39.9 27-39.9 54.9V416h-66.4V202.2h63.7v29.2h.9c8.9-16.8 30.6-34.5 62.9-34.5 67.2 0 79.7 44.3 79.7 101.9V416z" />
                                        </svg>
                                    </a>

                                    <a class=" d-inline-block un-link share_btn" href="https://whatsapp.com{{$shareTitleSocial}}%20{{$shareUrlSocial}}" target="_blank">
                                        <svg width="100%" height="100%" viewBox="0 0 448 512">
                                            <path
                                                style="
                                                                                                                                fill: none;
                                                                                                                                stroke: var(--accent-color);
                                                                                                                                stroke-linecap: round;
                                                                                                                                stroke-linejoin: round;
                                                                                                                                stroke-width: 32px;
                                                                                                                                "
                                                d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z" />
                                        </svg>
                                    </a>
                                    
                                </div>
                            </div>
                            
                        </div>
                    </div>
    
                </div>
                <!-- -/ pridct details -->
            </div>
        </div>
        <!-- pop up -->
        <div id="video_popup" class="w-100 video-popup d-none position-fixed">
            <div class=" center-flex bg-warning"><button class="btn btn_hide_video d-inline-block p-0" onclick="closeVideo()"><img class=" img-full" src="/img/icon/hiden.png" alt="hide"></button></div>
            <div class=" w-100 h-100 d-flex justify-content-center">
                <iframe id="product_vedio" class="iframe_video" width="100%" height="100%" src="" title="YouTube video player"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
        <!-- -/ pop up -->
    </section>
    <!-- -/ product details section -->

    
    
    
    <!-- product discription -->
    <section>
    
        <div class="container">
            <div>
                <div>
                    <div class="py-2 mt-1">
                        <div class="discription_title border-bottom border-1 border-success pointer primary-color kodchasan-regular"
                            onclick="checkDisc(this)">
                            <span class="kodchasan-medium fs-20">Description</span>
                        </div>
                        <div class="discription_content disc_hide_content kodchasan-regular fs-18 mt-2 primary-color">
                            {!! $product->description !!}
                        </div>
                    </div>

                    <div class="py-2 mt-1 primary-color">
                        <div class="discription_title border-bottom border-1 border-success pointer" onclick="checkDisc(this)">
                            <span class="kodchasan-medium fs-20">Reviews</span>
                        </div>

                        <div class="discription_content disc_hide_content kodchasan-regular fs-18 mt-2">
                            <div>
                                @foreach ($this->productReviews() as $review)
                                    <div>
                                        <div class=" d-flex gap-1 mb-2 align-items-center">
                                            <div class="review_avatar">
                                                @if ($review?->user?->image)
                                                    <img class="img-full rounded-circle" src="{{asset('storage/'.$review?->user?->image)}}" alt="">
                                                @else
                                                    <img class="img-full rounded-circle" src="/img/undraw_profile.svg" alt="">
                                                @endif
                                            </div>
                                            @if ($review?->user?->name)                                                
                                                <p class="h5 primary-color kodchasan-regular">{{$review?->user?->name}}</p>
                                            @else
                                                <p class="h5 primary-color kodchasan-regular">{{$review?->commenter}}</p>
                                            @endif
                                        </div>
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
                                        <div class=" ms-3 ps-3 primary-color kodchasan-regular">
                                            <p>{{$review->comment}}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class=" row">
                                <div class=" col-md-8 col-lg-6">{{$this->productReviews()->links()}}</div>
                            </div>
                        </div>


                    </div>
    
                    <div class="py-2 mt-1 primary-color kodchasan-regular">
                        <div class="discription_title border-bottom border-1 border-success pointer"
                            onclick="checkDisc(this)">
                            <span class="kodchasan-medium fs-20">Terms and Conditions</span>
                        </div>
                        <div class="discription_content disc_hide_content kodchasan-regular fs-18 mt-2">
                            
                            <p>
                                Dear Customer, we try our best from our end to provide you
                                the best customer experience.
                            </p>
    
                            <p>
                                <b>**The delivery of your order is subjected to availability
                                    of stock.</b>
                            </p>
    
                            <p>
                                <b>**Check and receive your product in front of the delivery
                                    man. If your product is damaged, defective, incorrect or
                                    has any mismatch in size or pricing issue at the time of
                                    delivery, please return it immediately to the delivery
                                    person.</b>
                            </p>
    
                            <p>
                                For any assistance, you can call our customer service at
                                09666200300. (9.00am to 9.00pm except Govt. holidays) But in
                                case if you couldn't reach the customer service, you can
                                provide your issue details after selecting the proper issue
                                section in our Report Issue Section.
                            </p>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <script>
        function checkDisc(e) {
              e.parentElement.children[1].classList.toggle("disc_hide_content");
            //   console.log(e.parentElement.children[1]);
            }
    </script>
    <!-- product discription -->
</main>


