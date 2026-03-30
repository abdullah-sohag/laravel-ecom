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
        if ($this->available != null) {
            
            if ($this->available <= $this->quantity) {
                $this->quantity = $this->available;
            } else {
                $this->quantity ++;
            }

            if ($this->shoppingCart) {
                ShoppingCart::update($this->shoppingCart,$this->quantity);
            }
        }else {
            $this->dispatch("swal.alete", title: '!', message: "Please select fetures and attributs", icon: 'error');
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
            $this->dispatch("swal.alete", title: '!', message: "Please select fetures and attributs", icon: 'error');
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
            $this->dispatch("swal.alete", title: '!', message: "Please select fetures and attributs", icon: 'error');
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

    @push('scripts') 
        <script>
            
        </script>    
    @endpush

    <!--  product details -->
    <section class=" py-2">
        <div class="container">
            <div class="row">
                <!-- product img -->
                <div class="col-md-5">
                    <!-- display -->
                    <div class="display_contents position-md-relative">
                        <div class="img" id="img">
                            <img id="displayImg" class="img-full" src="{{route('img',$displayPhoto)}}" alt="{{$displayPhoto}}" />
                        </div>
                        <div class="preview d-hide d-md-block" id="preview"></div>
                    </div>
    
                    <!-- -/ display -->
    
                    <!-- product img slide -->
                    @island
                    <div wire:show="{{count($product->product2photos)>0}}" class="mt-2">
                        
                        <div class="product_imgs splide" aria-label="Splide Basic HTML Example">
                            <div class="splide__track">
                                <ul class="splide__list">
                                    @foreach ($product->product2photos as $item)
                                        <li wire:key='{{$item->id}}' class="splide__slide center-flex">
                                            <div class="product_img_holde">
                                                <img class="img-full pointer" src="{{route('img',$item->photo)}}" alt="{{$item->photo}}" />
                                            </div>
                                        </li>
                                    @endforeach                                    
                                </ul>
                            </div>
                        </div>

                    </div>
                    @endisland
                    <!-- -/ product img slide -->
                </div>
                <!-- product img -->
    
                @script
                <script>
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
    
                  let productImgSplid = true;
                  function product_imgs(){
                    if (productImgSplid) {                        
                        new Splide(".product_imgs", {
                            type: "loop",
                            perPage: 3,
                            perMove: 1,
                            drag: "free",
                            autoplay: false,
                            gap: ".5rem",
                            pagination: false,
                        }).mount();
                        productImgSplid = false;
                    }
                  }

                  document.addEventListener('livewire:navigated',()=>{
                      product_imgs()
                    })

    
                  let clickedImg = document.querySelectorAll(".product_img_holde");
                  clickedImg.forEach((e) => {
                    e.children[0].addEventListener("click", (f) => {
                      document.querySelector("#displayImg").src = f.target.src;
                    });
                  });

                </script>
                @endscript
                
                <!-- pridct details -->
                <div class="col-md-7">
                    <div>
                        <div>
                            <h2 class="h1 kodchasan-bold text-uppercase primary-color">
                                {{$product->name}}
                            </h2>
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
                                    <span class="kodchasan-semibold h2 text-decoration-line-through amount">
                                        {{$this->product?->product2sku->first()->regular_price}}</span>
                                    <span class="kodchasan-bold h2 amount">{{$this->product?->product2sku->first()->sales_price}}</span>
                                </div>
                            @else
                                <div class="d-flex gap-3 my-1">
                                    <span class="kodchasan-bold h2 amount">{{$this->product?->product2sku->first()->regular_price}}</span>
                                </div>
                            @endif
                            
                        @else
                            @if ($this->product_sku)
                                @if ($this->sales_price > 0 && $this->is_on_sale_date && $this->is_on_sale_status)
                                    <div class="d-flex gap-3 my-1">
                                        <span class="kodchasan-semibold h2 text-decoration-line-through amount">
                                            {{$this->regular_price}}</span>
                                        <span class="kodchasan-bold h2 amount">{{$this->sales_price}}</span>
                                    </div>
                                @else
                                    <div class="d-flex gap-3 my-1">
                                         <span class="kodchasan-bold h2 amount">{{$this->regular_price}}</span>
                                    </div>
                                @endif
                                
                            @else
                                @if ($this->product?->product2sku->max('sales_price') > 0 && $this->is_on_sale_date && $this->is_on_sale_status)
                                    <div class="d-flex gap-3 my-1">
                                        <span class="kodchasan-semibold h2 text-decoration-line-through amount">
                                            {{$this->product?->product2sku->min('regular_price')}} -
                                            {{$this->product?->product2sku->max('regular_price')}}</span>
                                        <span class="kodchasan-bold h2 amount">{{$this->product?->product2sku->min('sales_price')}} -
                                            {{$this->product?->product2sku->max('sales_price')}}</span>
                                    </div>
                                @else
                                    <span class="kodchasan-bold h2 amount">{{$this->product?->product2sku->min('regular_price')}} -
                                        {{$this->product?->product2sku->max('regular_price')}}</span>
                                @endif
                                
                            @endif
                        @endif

                        <div>
                            <p class="kodchasan-regular fs-18"> {{$product->short_description}} </p>
                        </div>
    
                        <div class="my-1">
                            <ul>
                                <li class="kodchasan-semibold fs-16 text-danger">
                                    PLEASE CHECK THE PRODUCT INFRONT OF DELIVERY MAN
                                </li>
                                <li class="kodchasan-semibold fs-16 text-danger">
                                    Offer is only valid at batabd.com
                                </li>
                                <li class="kodchasan-semibold fs-16">FREE SHIPPING</li>
                            </ul>
                        </div>
                        
                        @foreach ($this->attributes() as $attr)
                            
                            @if ($attr['name'] == 'color')
                            
                                <div wire:key="{{$attr['id']}}" class="my-2">
                                    <div class="h3 kodchasan-medium">Color <span>*</span></div>
                                    <div class="d-flex gap-2">
                                        @foreach ($attr['value'] as $itemValue)
                                        
                                        <div>
                                            <input wire:click='skuSelect' wire:model.live="selected_p_attr.{{$attr['name']}}" value="{{$itemValue}}" class=" pointer" type="radio" name="p_attr_{{$attr['id']}}" >
                                            <label> <span class=" text-capitalize">{{$itemValue}}</span> <span style="background-color: {{$itemValue}};" class="border border-1 border-dark d-inline-block color_bar"></span></label>
                                        </div>
                                        
                                        @endforeach
                                
                                    </div>
                                </div>
                            
                            @else

                            <div wire:key="{{$attr['id']}}" class="my-2">
                                <div class="h3 kodchasan-medium">{{$attr['name']}} <span>*</span></div>
                            
                                <div class="d-flex gap-2">
                                    @foreach ($attr['value'] as $itemValue)
                                    <div wire:key="{{$loop->index}}">
                                        <input wire:click='skuSelect' wire:model.live="selected_p_attr.{{$attr['name']}}" value="{{$itemValue}}" class=" pointer" type="radio" name="p_attr_{{$attr['id']}}">
                                        <label class=" text-uppercase">{{$itemValue}}</label>
                                    </div>
                                    @endforeach
                            
                                </div>
                            </div>
                            @endif

                            
                        @endforeach
                        
    
                        
    
                        <div class="my-2">
                            <div class="h3 kodchasan-medium">Quantity <span>*</span></div>
                            <div class="d-flex gap-2 d-flex gap-3">
                                <button wire:click="quantity_minus" class="btn pointer fs-18 fw-bold primary-color border border-1 border-info">
                                    -
                                </button>
                                <span class="fs-18 fw-bold p-2 primary-color">{{$this->quantity}}</span>
                                <button wire:click="quantity_plus" class="btn pointer fs-18 fw-bold primary-color border border-1 border-info">
                                    +
                                </button>
                            </div>
    
                            <div class="d-flex gap-2 kodchasan-regular fs-18 mt-2">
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
                            <div class="my-3">
                                <button wire:click='orderBtn' class="btn primary-bg secondary-color kodchasan-bold fs-16 px-4">
                                    Buy Now
                                </button>
                            </div>
                            @endif
                            
                        </div>
                    </div>
    
                </div>
                <!-- pridct details -->
            </div>
        </div>
    </section>
    <!-- -/ product details -->
    
    
    <!-- product discription -->
    <section>
    
        <div class="container">
            <div>
                <div>
                    <div class="py-2 mt-1">
                        <div class="discription_title border-bottom border-1 border-success pointer"
                            onclick="checkDisc(this)">
                            <span class="kodchasan-medium fs-20">Description</span>
                        </div>
                        <div class="discription_content disc_hide_content kodchasan-regular fs-18 mt-2">
                            {!! $product->description !!}
                        </div>
                    </div>

                    <div class="py-2 mt-1">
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
                                                    <img class="img-full rounded-circle" src="{{route('img',$review?->user?->image)}}" alt="">
                                                @else
                                                    <img class="img-full rounded-circle" src="/img/undraw_profile.svg" alt="">
                                                @endif
                                            </div>
                                            @if ($review?->user?->name)                                                
                                                <p class="h5">{{$review?->user?->name}}</p>
                                            @else
                                                <p class="h5">{{$review?->commenter}}</p>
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
                                        <div class=" ms-3 ps-3">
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
    
                    <div class="py-2 mt-1">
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


