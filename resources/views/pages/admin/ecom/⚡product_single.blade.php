<?php

use App\Models\Product;
use App\Models\Product_attribute;
use App\Models\Product_attribute_sku;
use App\Models\Product_photos;
use App\Models\Sku;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\product_review;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new
#[Layout('layouts::admin')]
class extends Component
{
    use WithFileUploads;
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    public Product $product;
    
    public function mount($id){
        $this->product = Product::findOrFail($id);
    }

    // sku
    public $skuPopup=false;
    public $skuUpdate=false;
    public $skuUpdateImg='';
    public $skuUpdateId='';

    #[Validate('required|unique:skus')]
    public $SKU = '';
    #[Validate('required',onUpdate:true)]
    public $regular_price = '';
    #[Validate('required',onUpdate:true)]
    public $sales_price = '';
    #[Validate('numeric',onUpdate:true)]
    public $product_weight = '';
    #[Validate('required',onUpdate:true)]
    public $quantity = '';
    #[Validate('image|max:1024')]
    public $img = '';
    #[Validate('nullable',onUpdate:true)]
    public $video = '';

    

    public function skuRefresh(){
        $this->SKU='';
        $this->regular_price='';
        $this->sales_price='';
        $this->product_weight='';
        $this->quantity='';
        $this->img='';
        $this->video='';
        $this->skuUpdateImg = '';
        $this->skuUpdateId = '';
        $this->skuUpdate = false;
        
    }

    public function skuAddBtn(){
        $this->skuPopup = true;
        $this->skuRefresh();
        $this->attributePopup=false;
        $this->sku_attr_popup = false;
        $this->gelary_popup = false;
    }

    public function skuAdd(){
        $this->validate();
        $newSku = new Sku();
        $newSku->SKU = $this->SKU;
        $newSku->regular_price = $this->regular_price;
        $newSku->sales_price = $this->sales_price;
        $newSku->weight = $this->product_weight;
        $newSku->quantity = $this->quantity;
        $newSku->product_id = $this->product->id;
        $newSku->video = $this->video;
        if ($this->img) {
            // $imgName = 'Sku-'.time().'-'.$this->img->getClientOriginalName();
            // $imgPath = $this->img->storeAs('images',$imgName);
            // $newSku->img = $imgName;
            $imgPath = $this->img->store('images','public');
            $newSku->img = $imgPath;
        } 
        $newSku->save(); 

        $this->skuRefresh();
        $this->reset('SKU');
        $this->skuPopup = false;
        $this->dispatch("swal.msg", title: 'Success', message: "Sku has been created successfully", icon: 'sucess');
    }
    #[Computed]
    public function skuList(){
        return Sku::where('product_id',$this->product->id)->get();
    }

    public function skuEdit($id){
        $sku = SKU::where('id',$id)->first();
        $this->skuUpdateId=$sku->id;
        $this->SKU=$sku->SKU;
        $this->regular_price=$sku->regular_price;
        $this->sales_price=$sku->sales_price;
        $this->product_weight=$sku->weight;
        $this->quantity=$sku->quantity;
        $this->skuUpdateImg=$sku->img;
        $this->video=$sku->video;
        $this->skuPopup = true;
        $this->skuUpdate = true;
    }

    public function sku_validate($id){
        $validated = Validator::make(
            ['SKU'=>$this->SKU,'regular_price'=>$this->regular_price,'sales_price'=>$this->sales_price,'weight'=>$this->product_weight,'quantity'=>$this->quantity,'img'=>$this->img, 'video'=>$this->video,],
            ['SKU'=>['required',Rule::unique('skus')->ignore($id)],'regular_price'=>'required','sales_price'=>'required','weight'=>'numeric','quantity'=>'required','img'=>'image|max:1024', 'video'=>'nullable'],
        )->validate();
    }

    public function skuupdate(){
        $this->sku_validate($this->skuUpdateId);
        $upSku = SKU::where('id',$this->skuUpdateId)->first();
        $upSku->SKU = $this->SKU;
        $upSku->regular_price = $this->regular_price;
        $upSku->sales_price = $this->sales_price;
        $upSku->weight = $this->product_weight;
        $upSku->quantity = $this->quantity;
        $upSku->video = $this->video;

        if ($this->img) {
        //     if ($upSku->img && Storage::exists("/images/".$upSku->img)) {
        //     unlink(base_path("storage/app/private/images/".$upSku->img));
        //     }
        // $imgNameU = 'Sku-'.time().'-'.$this->img->getClientOriginalName();
        // $imgPath = $this->img->storeAs('images',$imgNameU);
        // $upSku->img = $imgNameU;

        if ($upSku->img && Storage::disk('public')->exists($upSku->img)) {
            Storage::disk('public')->delete($upSku->img);
        }
        
        $img_path = $this->img->store('images','public');

        $upSku->img = $img_path;
        }

        $upSku->update();

        $this->skuUpdate = false;
        $this->skuPopup = false;
        $this->skuRefresh();
        $this->dispatch("swal.msg", title: 'Success', message: "Sku has been updated successfully", icon: 'sucess');
    }

    public function skuDelete($id){
        if ($sku = SKU::where('id',$id)->first()) {
            // if ($sku->img && Storage::exists("/images/".$sku->img)) {
            // unlink(base_path("storage/app/private/images/".$sku->img));
            // }
            if ($sku->img && Storage::disk('public')->exists($sku->img)) {
                Storage::disk('public')->delete($sku->img);
            }
            $sku->delete();
            $this->dispatch("swal.msg", title: 'Success', message: "Sku is has been Delete successfully", icon: 'sucess');
        }
    }
    // -/sku

    // attribute
    public $attributePopup = false;
    public $attributeUpdate = false;

    public $att_name = '';
    public $att_up_id = '';

    public function att_updateReset(){
        $this->attributeUpdate = false;
    }

    public function att_validate(){
        $validated = Validator::make(
        ['att_name'=>$this->att_name],
        ['att_name'=>'required'],
        ['required'=>'The :attribute field is required']
        )->validate();
    }

    public function att_add_btn(){
        $this->attributePopup = true;
        $this->att_name = '';
        $this->skuPopup = false;
        $this->sku_attr_popup = false;
        $this->gelary_popup = false;
        $this->att_updateReset();
    }

    public function att_add(){
        $this->att_validate();
        Product_attribute::create([
        'name'=>strtolower($this->att_name),        
        'product_id'=>$this->product->id,        
        ]);

         $this->att_name = '';
         $this->attributePopup = false;
         $this->dispatch("swal.msg", title: 'Success', message: "Attribute has been created successfully", icon: 'sucess');
    }

    public function att_Edit($id){
        $this->attributePopup = true;
        $this->attributeUpdate = true;
        $att = Product_attribute::where('id',$id)->first();
        $this->att_name = $att->name;
        $this->att_up_id = $att->id;
        
    }

    public function att_update(){
        $this->att_validate();
        $upAtt = Product_attribute::where('id',$this->att_up_id)->first();
        $upAtt->name = strtolower($this->att_name);
        $upAtt->update();
        $this->att_name = '';
        $this->att_up_id = '';
        $this->attributePopup = false;
        $this->attributeUpdate = false;

        $this->dispatch("swal.msg", title: 'Success', message: "Attribute has been updated successfully", icon: 'sucess');
    }

    public function att_del($id){
        $upAtt = Product_attribute::where('id',$id)->first();
        $upAtt->delete();
        $this->dispatch("swal.msg", title: 'Success', message: "Attribute has been Delete successfully", icon: 'sucess');
    }

    #[Computed]
    public function att_list(){
        return Product_attribute::where('product_id',$this->product->id)->get();
    }
    // -/ attribute

    // sku & attribute value
    public $sku_attr_popup = false;
    public $sku_attr_update = false;
    public $sku_attr_update_id = '';

    public $select_sku = '';
    public $select_attr = '';
    public $sku_attr_value = '';

    public function sku_att_validate(){
        $validated = Validator::make(
        ['select_sku'=>$this->select_sku,'select_attr'=>$this->select_attr,'sku_attr_value'=>$this->sku_attr_value],
        ['select_sku'=>'required','select_attr'=>'required','sku_attr_value'=>'required'],
        ['required'=>'The :attribute field is required']
        )->validate();
    }

    public function sku_attr_add_btn(){
        $this->sku_attr_popup = true;
        $this->skuPopup = false;
        $this->attributePopup=false;
        $this->sku_attr_update=false;
        $this->gelary_popup=false;
        $this->sku_attr_update_id='';

        $this->sku_attr_value = '';
        $this->select_sku = '';
        $this->select_attr = '';
    }

    public function sku_att_add(){
        $this->sku_att_validate();
        Product_attribute_sku::create([
            'value'=>strtolower($this->sku_attr_value),
            'sku_id'=>$this->select_sku,
            'product_id'=>$this->product->id,
            'product_attribute_id'=>$this->select_attr,
        ]);

        $this->sku_attr_value = '';
        $this->select_sku = '';
        $this->select_attr = '';
        $this->sku_attr_popup = false;
        $this->dispatch("swal.msg", title: 'Success', message: "Attribute value has been created successfully", icon: 'sucess');;
        
    }

    public function sku_att_Edit($id){
        $this->sku_attr_popup = true;
        $this->sku_attr_update = true;
        $this->sku_attr_update_id = $id;
        $this->skuPopup = false;
        $this->attributePopup=false;

        $skuAttr = Product_attribute_sku::where('id',$id)->first();
        $this->select_sku = $skuAttr->sku_id;
        $this->select_attr = $skuAttr->product_attribute_id;
        $this->sku_attr_value = $skuAttr->value;
        

    }

    public function sku_att_update(){
        $skuAttr = Product_attribute_sku::where('id',$this->sku_attr_update_id)->first();
        $this->sku_att_validate();
        $skuAttr->sku_id = $this->select_sku;
        $skuAttr->product_attribute_id = $this->select_attr;
        $skuAttr->value = strtolower($this->sku_attr_value);
        $skuAttr->update();

        $this->sku_attr_value = '';
        $this->select_sku = '';
        $this->select_attr = '';
        $this->sku_attr_popup = false;
        $this->sku_attr_update_id = '';
        $this->dispatch("swal.msg", title: 'Success', message: "Attribute Value has been updated successfully", icon: 'sucess');
    }

    public function sku_att_del($id){
        Product_attribute_sku::where('id',$id)->first()->delete();
        $this->dispatch("swal.msg", title: 'Success', message: "Attribute Value has been Delete successfully", icon: 'sucess');
    }

    #[Computed]
    public function sku_att_list(){
        return Product_attribute_sku::where('product_id',$this->product->id)->with('sku')->with('product_attribute')->get();
    }
    // -/ sku & attribute value

    // Product photos/gelary
    public $gelary_popup = false;
    public $gelary_img = '';

    public function gelary_validate(){
        $validated = Validator::make(
        ['gelary_img'=>$this->gelary_img],
        ['gelary_img'=>'required|image|max:1024'],
         )->validate();
    }

    public function gelary_add_btn(){
        $this->gelary_popup = true;
        $this->sku_attr_popup = false;
        $this->skuPopup = false;
        $this->attributePopup=false;
        $this->sku_attr_update=false;
        $this->sku_attr_update_id='';
        
        $this->sku_attr_value = '';
        $this->select_sku = '';
        $this->select_attr = '';
        $this->gelary_img = '';
    }

    public function gelary_img_add(){
        $this->gelary_validate();
        if ($this->gelary_img) {
            // $imgName = 'Gelary-'.time().'-'.$this->gelary_img->getClientOriginalName();
            // $imgPath = $this->gelary_img->storeAs('images',$imgName);

            $imgPath = $this->gelary_img->store('images','public');

            Product_photos::create([
                'photo'=>$imgPath,
                'product_id'=>$this->product->id
            ]);
            $this->dispatch("swal.msg", title: 'Success', message: "Photo Add successfuly", icon: 'sucess');
        }
        $this->gelary_popup = false;
        $this->gelary_img = '';
    }

    public function gelaryImgDelete($id){
        if ($photo = Product_photos::where('id',$id)->first()) {
            // if ($photo->img && Storage::exists("/images/".$photo->img)) {
            //     unlink(base_path("storage/app/private/images/".$photo->img));
            // }
            if ($photo->photo && Storage::disk('public')->exists($photo->photo)) {
               
                Storage::disk('public')->delete($photo->photo);
            }
        $photo->delete();
        $this->dispatch("swal.msg", title: 'Success', message: "Photo has been Delete successfully", icon: 'sucess');
        }
    }

    #[Computed]
    public function gelary_list(){
        return Product_photos::where('product_id',$this->product->id)->get();
    }
    // -/ Product photos/gelary

    public $rating = [1,2,3,4,5], $commenter, $ratingCount = 0, $reviewComment;
    public function productReviews(){
        return product_review::where('product_id',$this->product->id)->orderBy('created_at','DESC')->paginate(5);
    }

    public function delete_review($id){
        product_review::find($id)->delete();
        $this->dispatch("swal.msg", title: 'Success', message: "Review has been Delete successfully", icon: 'sucess');
    
    }

    public function reviewActive_stats($id){
        $reviewStats = product_review::find($id);
        $reviewStats->is_active = !$reviewStats->is_active;
        $reviewStats->save();
        $this->dispatch("swal.msg", title: 'Success', message: "stus has been change successfuly", icon: 'sucess');
    }

    public function setRating($r){
        if ($this->ratingCount == $r) {
            $this->ratingCount = 0;
        }else {
            $this->ratingCount = $r;
        }
    }

    public function reviewSubmit(){
        $valid_check = Validator::make(
        [
        'reviewComment'=>$this->reviewComment,
        'commenter'=>$this->commenter,
        ],
        [
        'reviewComment'=>'required',
        'commenter'=>'required',
        ]
        );
        $valid_check->validate();

        $newReview = new product_review();
        
        $newReview->product_id = $this->product->id;
        $newReview->commenter = $this->commenter;
        $newReview->rating = $this->ratingCount;
        $newReview->comment = $this->reviewComment;
        $newReview->save();
        
        $this->ratingCount = 0;
        $this->commenter = '';
        $this->reviewComment = '';
        $this->dispatch("swal.msg", title: 'Success', message: "Review has been submited successfuly", icon: 'sucess');

    }

};
?>

<section>

    <!-- page title -->
    <livewire:utility.admin.page_title name='Product - {{$product->name}}' />
    <!-- -/page title -->


    <!-- back button -->
    <!--<div class=" kodchasan-regular primary-color d-flex gap-2 align-items-center">
        <button onclick="history.go(-1)" type="button" class="btn btn-primary"> Back
        </button>

    </div>-->
    <!-- -/back button -->

    <div class=" row mt-2">

        <!-- sku -->
        <div class=" col-6">
            <p class=" h2">SKU <button wire:click='skuAddBtn' class="btn btn-primary">Add</button>
            </p>

            <!-- poppu form sku -->
            <div class=" position-relative ">
                <div wire:show='skuPopup' class=" position-absolute w-100 secondary-bg primary-color">
                    <div class=" center-flex">
                        <button wire:click='skuPopup = false;skuRefresh()' class="btn btn-danger">Close</button>
                    </div>
                    <div>

                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Product SKU</label>
                            <input type="text" class="form-control" wire:model.live.blur='SKU'
                                placeholder="Product SKU">
                            @error('SKU')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>                        

                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Product Regular Price</label>
                            <input type="number" class="form-control" wire:model.live.blur='regular_price'
                                placeholder="Product Regular Price">
                            @error('regular_price')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Product Sales Price</label>
                            <input type="number" class="form-control" wire:model.live.blur='sales_price'
                                placeholder="Product Sales Price">
                            @error('sales_price')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Product weight in kg</label>
                            <input type="number" class="form-control" wire:model.live.blur='product_weight'
                                placeholder="Product weight in kg">
                            @error('product_weight')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Product Quantity</label>
                            <input type="number" class="form-control" wire:model.live.blur='quantity'
                                placeholder="Product Quantity">
                            @error('quantity')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Product Image</label>
                            <div class="row">
                                <div class=" col-7">
                                    <input type="file" wire:model.live.blur='img' class="form-control"
                                        placeholder="Select Image" accept=".jpg,.png,.jpeg">
                                </div>

                                <div class=" col-5">
                                    @if ($img)
                                        @php
                                            $canPreview = in_array($img->guessExtension(),['png','jpg','jpeg'])
                                        @endphp
                                        @if ($canPreview)
                                            <img class="up_img" src="{{$img->temporaryUrl()}}">
                                        @endif
                                    
                                    @else
                                    <img class="up_img" src="{{asset('storage/'.$skuUpdateImg)}}">
                                    @endif
                                </div>



                            </div>

                            @error('img')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Product video url</label>
                            <input type="text" class="form-control" wire:model.live.blur='video' placeholder="Product video url">
                            @error('video')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>

                        <br>

                        <div class="form-group">
                            <button
                             @if ($this->skuUpdate)
                                 wire:click='skuupdate'
                             @else
                             wire:click='skuAdd'
                             @endif
                             wire:loading.attr="disabled"
                              class="btn btn-primary form-control"> <span wire:loading.remove>Submit</span> <span
                                    wire:loading>....</span></button>
                        </div>

                    </div>
                </div>
            </div>
            <!-- -/ poppu form sku -->

            <table class="table table-striped primary-color">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">SKU</th>
                        <th scope="col">Price</th>
                        <th scope="col">Sales price</th>
                        <th scope="col">Weight (kg)</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Img</th>
                        <th scope="col">video</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($this->skuList() as $item)
                    <tr wire:key='{{$loop->index}}'>
                        <th scope="row">{{$loop->index + 1}}</th>
                        <td class=" primary-color"> {{$item->SKU}} </td>
                        <td class=" primary-color"> {{$item->regular_price}} </td>
                        <td class=" primary-color"> {{$item->sales_price}} </td>
                        <td class=" primary-color"> {{$item->weight}} </td>
                        <td class=" primary-color"> {{$item->quantity}} </td>
                        <td class=" primary-color"> 
                            <div class="list_product_img">
                                @if ($item->img)
                                <img class=" img-full" src="{{asset('storage/'.$item->img)}}" alt="">
                                @endif
                            </div>
                        </td>
                        <td><a href="https://www.youtube.com/watch?v={{$item->video}}" target="_blank" rel="noopener noreferrer">show</a></td>
                        <td class=" primary-color">
                            <button wire:click="skuEdit('{{$item->id}}')">Edit</button>
                            <button wire:click="skuDelete('{{$item->id}}')" wire:confirm='Are you sure you want to delete this Product SKU?'>Delete</button>
                        </td>
                    </tr>
                    @endforeach



                </tbody>



            </table>

        </div>
        <!-- -/sku -->

        <!-- Attribute -->
        <div class=" col-6">

            <p class=" h2">Attributes <button 
                wire:click="att_add_btn" 
                class="btn btn-primary">Add</button>
            </p>

            <!-- poppu form Attributes -->
            <div class=" position-relative ">
                <div wire:show='attributePopup' class=" position-absolute w-100 secondary-bg primary-color">
                    <div class=" center-flex">
                        <button wire:click='attributePopup=false;' class="btn btn-danger">Close</button>
                    </div>

                    <div>
            
                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Product Attribute</label>
                            <input type="text" class="form-control" wire:model.live.blur='att_name' placeholder="Product Attribute">
                            @error('att_name')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div><br>
            
                        <div class="form-group">
                            <button @if ($this->attributeUpdate)
                                wire:click='att_update'
                                @else
                                wire:click='att_add'
                                @endif
                                wire:loading.attr="disabled"
                                class="btn btn-primary form-control"> <span wire:loading.remove>Submit</span> <span wire:loading>....</span></button>
                        </div>
            
                    </div>
                </div>
            </div>
            <!-- -/ poppu form Attributes -->

            <table class="table table-striped primary-color">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Attribute Name</th>
                        <th scope="col">action</th>
                    </tr>
                </thead>
            
                <tbody>
            
                    @foreach ($this->att_list() as $item)
                    <tr wire:key='{{$loop->index}}'>
                        <th scope="row">{{$loop->index + 1}}</th>
                        <td class=" primary-color"> {{$item->name}} </td>
                        
                        <td class=" primary-color">
                            <button wire:click="att_Edit('{{$item->id}}')">Edit</button>
                            <button wire:click="att_del('{{$item->id}}')" wire:confirm='Are you sure you want to delete this Product Attribute?'>Delete</button>
                        </td>
                    </tr>
                    @endforeach
            
            
            
                </tbody>
            
            
            
            </table>


        </div>
        <!-- -/Attribute -->
    </div>

    
    <div class=" row my-2">

        <!-- Attribute Value-->
        @if (count($this->att_list())>0 && count($this->skuList())>0)
        <div class=" col-6">

            <p class=" h2">SKU Attribute value
                <button wire:click="sku_attr_add_btn" class="btn btn-primary">Add</button>
            </p>
            
            <!-- poppu form Sku & Attributes -->
            <div wire:show="sku_attr_popup && !attributePopup" class=" position-relative ">
                <div class=" position-absolute w-100 secondary-bg primary-color">
                    <div class=" center-flex">
                        <button wire:click="sku_attr_popup = false" class="btn btn-danger">Close</button>
                    </div>
            
                    <div>

                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Select SKU</label>
                            <select class="form-control" wire:model.live='select_sku'>
                                <option>Select SKU</option>
                                @foreach ($this->skuList() as $item)
                                <option value="{{$item->id}}" wire:key='{{$loop->index}}'> {{$item->SKU}} </option>                                    
                                @endforeach

                            </select>

                            @error('select_sku')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div> <br>

                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Select Attribute</label>
                            <select class="form-control" wire:model.live='select_attr'>
                                <option>Select Attribute</option>
                                @foreach ($this->att_list() as $item)
                                <option value="{{$item->id}}" wire:key='{{$loop->index}}'> {{$item->name}} </option>
                                @endforeach
                        
                            </select>
                        
                            @error('select_attr')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div> <br>
            
                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Product SKU Attribute Value</label>
                            <input type="text" class="form-control" wire:model.live.blur='sku_attr_value' placeholder="Product SKU Attribute">
                            @error('sku_attr_value')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>
                        
                        <br>
            
                        <div class="form-group">
                            <button @if ($this->sku_attr_update)
                                wire:click='sku_att_update'
                                @else
                                wire:click='sku_att_add'
                                @endif
                                wire:loading.attr="disabled"
                                class="btn btn-primary form-control"> <span wire:loading.remove>Submit</span> <span wire:loading>....</span></button>
                        </div>
            
                    </div>
                </div>
            </div>
            <!-- -/ poppu form Sku & Attributes -->

            <table class="table table-striped primary-color">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Value</th>
                        <th scope="col">SKU</th>
                        <th scope="col">Attribute</th>
                        <th scope="col">action</th>
                    </tr>
                </thead>
            
                <tbody>
            
                    @foreach ($this->sku_att_list() as $item)
                    <tr wire:key='{{$loop->index}}'>
                        <th scope="row">{{$loop->index + 1}}</th>
                        <td class=" primary-color"> {{$item?->value}} </td>
                        <td class=" primary-color"> {{$item?->sku?->SKU}} </td>
                        <td class=" primary-color"> {{$item?->product_attribute?->name}} </td>
            
                        <td class=" primary-color">
                            <button wire:click="sku_att_Edit('{{$item->id}}')">Edit</button>
                            <button wire:click="sku_att_del('{{$item->id}}')"
                                wire:confirm='Are you sure you want to delete this Product Sku Attribute Value?'>Delete</button>
                        </td>
                    </tr>
                    @endforeach
            
            
            
                </tbody>
            
            
            
            </table>

        </div>
        @endif
        <!-- -/Attribute Value -->

        <!-- Product gelary-->
        <div class="col-6"> 
            <p class=" h2">Product gelary
                <button wire:click="gelary_add_btn" class="btn btn-primary">Add</button>
            </p>

            <!-- poppu form Sku & Attributes -->
            <div wire:show="gelary_popup && !sku_attr_popup && !attributePopup" class=" position-relative ">
                <div class=" position-absolute w-100 secondary-bg primary-color">
                    <div class=" center-flex">
                        <button wire:click="gelary_popup = false" class="btn btn-danger">Close</button>
                    </div>
            
                    <div>
            
                        
                        <div class="form-group">
                            <label class=" kodchasan-regular fs-18">Gelary Image</label>
                            <div class="row">
                                <div class=" col-7">
                                    <input type="file" wire:model.live.blur='gelary_img' class="form-control" placeholder="Select Image" accept=".jpg,.png,.jpeg">
                                </div>
                        
                                <div class=" col-5">
                                    @if ($gelary_img)
                                        @php
                                            $canPreview = in_array($gelary_img->guessExtension(),['png','jpg','jpeg'])
                                        @endphp
                                        @if ($canPreview)
                                            <img class="up_img" src="{{$gelary_img->temporaryUrl()}}">
                                        @endif
                                    
                                    @else
                                    <img class="up_img" src="{{asset('storage/'.$skuUpdateImg)}}">
                                    @endif
                                </div>
                        
                        
                        
                            </div>
                        
                            @error('gelary_img')
                            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                            @enderror
                        </div>
                        
            
                        <div class="form-group">
                            <button 
                                wire:click='gelary_img_add'
                               wire:loading.attr="disabled"
                                class="btn btn-primary form-control"> <span wire:loading.remove>Submit</span> <span wire:loading>....</span></button>
                        </div>
            
                    </div>
                </div>
            </div>
            <!-- -/ poppu form Sku & Attributes -->

            <table class="table table-striped primary-color">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Gelary Image</th>
                        <th scope="col">action</th>
                    </tr>
                </thead>

                <tbody>
                
                    @foreach ($this->gelary_list() as $item)
                    <tr wire:key='{{$loop->index}}'>
                        <th scope="row">{{$loop->index + 1}}</th>
                        <td class=" primary-color">
                            <div class="list_product_img">
                                @if ($item->photo)
                                <img class=" img-full" src="{{asset('storage/'.$item->photo)}}" alt="">
                                @endif
                            </div>
                        </td>
                        <td class=" primary-color">
                            <button wire:click="gelaryImgDelete('{{$item->id}}')"
                                wire:confirm='Are you sure you want to delete this Product Photo?'>Delete</button>
                        </td>
                    </tr>
                    @endforeach
                
                
                
                </tbody>

            </table>
        </div>
        <!-- -/Product gelary-->

    </div>

    <div class=" row my-2">

        <div>
            <p class=" h3">Product reviews</p>
        </div>

        <div class="discription_content disc_hide_content kodchasan-regular fs-18 mt-2">
            @foreach ($this->productReviews() as $review)
            <div class=" my-3">

                <div class=" d-flex gap-1 mb-2 align-items-center">
                    <div class="review_avatar">
                        @if ($review?->user?->image)
                        <img class="img-full rounded-circle" src="{{asset('storage/'.$review?->user?->image)}}" alt="">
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
        
                <div class=" ms-3 ps-3">
                    <button class="btn btn-danger" wire:click="delete_review({{$review->id}})">Delete</button>
                    <button wire:click="reviewActive_stats({{$review->id}})">
                        @if ($review->is_active)
                            Hide
                        @else
                            Show
                        @endif
                    </button>
                </div>
        
            </div>
            @endforeach
        </div>

        <div class=" row">
            <div class=" col-md-8 col-lg-6">{{$this->productReviews()->links()}}</div>
        </div>

    </div>  
    
    <div class=" row my-2">

        <div>
            <div class="h3">Name</div>
            <input type="text" wire:model='commenter'>
            @error('commenter')
            <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
            @enderror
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
        
        <div>
            <div class="h3">Comment</div>
            <div>
                <textarea wire:model.live.blur='reviewComment' cols="50" rows="5"></textarea>
                @error('reviewComment')
                <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                @enderror
            </div>
        </div>

        <div>
            <button wire:click='reviewSubmit' wire:loading.attr="disabled" class="btn btn-primary"><span wire:loading.remove>Submit</span> <span wire:loading>...</span> </button>
        </div>



    </div>

</section>

