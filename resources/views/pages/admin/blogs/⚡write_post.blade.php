<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\postcategory;
use App\Models\post;
use App\Models\tag;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\WithFileUploads;

new 
#[Layout('layouts::admin')]
class extends Component
{
    use WithFileUploads;

    public $title, $photo, $update_thumb_img, $excerpt, $content, $is_active, $pin, $category_posts_id;
    public $set_category_id;
    public $update_id;
    public $tags = [];
    public function changeParent($id){
        $this->set_category_id = $id;
    }

    public $backBtn = false;
    
    #[Computed]
    public function category_lists(){
    
        $list = [];
        $key = true;
        $i=true;
        $stop = false;
        $p;
        while ($key && $this->set_category_id) {
            
            if ($i) {
                $q = postcategory::where('id',$this->set_category_id)->first();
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
        
        if (count($list)>0) {
            $this->backBtn = true;
        }else {
            $this->backBtn = false;
        }
        
        return array_reverse($list);
    }

    #[Computed]
    public function set_categories(){
        return postcategory::where('parent_id',$this->set_category_id)->get();
    }

    public function tagsList(){
        return tag::all();
    }

    public function addPost(){
        
        $valid_check = Validator::make(
            [
            'set_category_id'=>$this->set_category_id,
            'title'=>$this->title,
            'photo'=>$this->photo,
            'excerpt'=>$this->excerpt,
            'content'=>$this->content,
            'is_active'=>$this->is_active,
            'pin'=>$this->pin
            ],
            [
            'set_category_id'=>'required',
            'title'=>'required|unique:posts',
            'photo'=>'image|max:1024',
            'excerpt'=>'required',
            'content'=>'required',
            'is_active'=>'required',
            'pin'=>'nullable',
            ],
        );
        $valid_check->validate();

        $newPost = new post();
        $newPost->user_id = Auth::user()->id;
        $newPost->postcategory_id = $this->set_category_id;
        $newPost->title = $this->title;

        if ($this->photo) {
            // $imgName = 'post-thumb-'.time().'-'.$this->photo->getClientOriginalName();
            // $imgPath = $this->photo->storeAs('images',$imgName);
            // $newPost->photo = $imgName; 
            $imgPath = $this->photo->store('images','public');       
            $newPost->photo = $imgPath;        
        }
        $newPost->excerpt = $this->excerpt;
        $newPost->content = $this->content;
        $newPost->is_active = $this->is_active;
        $newPost->pin = $this->pin;
        $newPost->save();
        $newPost->tags()->sync($this->tags);
        $this->dispatch("swal.msg", title: 'Success', message: "Post has been created successfuly", icon: 'sucess');
        
    }

    public function updatePost(){
        
        $valid_check = Validator::make(
            [
            'set_category_id'=>$this->set_category_id,
            'title'=>$this->title,
            'photo'=>$this->photo,
            'excerpt'=>$this->excerpt,
            'content'=>$this->content,
            'is_active'=>$this->is_active,
            'pin'=>$this->pin
            ],
            [
            'set_category_id'=>'required',
            'title'=>['required',Rule::unique('posts')->ignore($this->update_id)],
            'photo'=>'image|max:1024|nullable',
            'excerpt'=>'required',
            'content'=>'required',
            'is_active'=>'required',
            'pin'=>'nullable',
            ],
        );
        $valid_check->validate();
        
        
        $post = post::where('id',$this->update_id)->first();
        $post->postcategory_id = $this->set_category_id;
        $post->title = $this->title;

        if ($this->photo) {
            // if ($post->photo && Storage::exists("/images/".$post->photo)) {
            //     unlink(base_path("storage/app/private/images/".$post->photo));
            // }
            // $imgNameU = 'post-thumb-'.time().'-'.$this->photo->getClientOriginalName();
            // $imgPath = $this->photo->storeAs('images',$imgNameU);
            // $post->photo = $imgNameU;

            if ($post->photo && Storage::disk('public')->exists($post->photo)) {
                Storage::disk('public')->delete($post->photo);
            }

            $img_path = $this->photo->store('images','public');
            $post->photo = $img_path;
        }

        $post->excerpt = $this->excerpt;
        $post->content = $this->content;
        $post->is_active = $this->is_active;
        $post->pin = $this->pin;
        $post->update();
        $post->tags()->sync($this->tags);
        $this->dispatch("swal.msg", title: 'Success', message: "Post has been updated successfuly", icon: 'sucess');

    }

    public function mount($uid = null){
        if ($post = post::where('uuid',$uid)->first()) { 
            $this->set_category_id = $post->postcategory_id;
            $this->title = $post->title;
            $this->update_thumb_img = $post->photo;
            $this->excerpt = $post->excerpt;
            $this->content = $post->content;
            $this->is_active = $post->is_active;    
            $this->pin = $post->pin;    
            $this->update_id = $post->id;
            $this->tags = $post->tags->pluck('id')->toArray();
        }
        
    }

};
?>

<section>
    <div class=" container">
        <div class=" row">
            <div class=" col-10">

                <div class="form-group">
                    <p>Category</p>
                
                    <div>
                        @foreach ($this->set_categories() as $item)
                        <span wire:key='{{$loop->index}}' wire:click="changeParent({{$item->id}})"
                            class="btn border border-1 border-info primary-color"> {{$item->name}} </span>
                        @endforeach
                    </div>
                
                    <div class="set_selected_category">
                        select category
                        <span wire:show="backBtn" wire:click="changeParent({{'null'}})"
                            class="btn border border-1 border-info primary-color">
                            Reset </span>
                
                        @foreach ($this->category_lists() as $item)
                        <span wire:click="changeParent({{$item->id}})" wire:key='{{$loop->index}}'
                            class="btn border border-1 border-primary primary-color"> {{$item->name}} </span>
                        @endforeach
                
                    </div>
                
                
                    @error('set_category_id')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                
                </div>
                
                {{-- {{implode(',',$tags)}} --}}
                <div class="form-group my-2">
                    <label class=" kodchasan-regular fs-18">Tags</label>
                    {{-- <select class="form-control" wire:model.live.blur="tags" multiple>
                        @foreach ($this->tagsList() as $item)
                            <option value="{{$item->id}}" >{{$item->name}}</option>
                        @endforeach
                    </select> --}}
                    <br>
                    @foreach ($this->tagsList() as $item)                        
                        <input type="checkbox" value="{{$item->id}}" wire:model.live="tags"> <span>{{$item->name}}</span><br>
                    @endforeach
                </div>

                <div class="form-group my-2">
                    <label class=" kodchasan-regular fs-18">Post Title</label>
                    <input type="text" class="form-control" wire:model.live.blur='title' placeholder="title">
                    @error('title')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

                <div class="form-group my-2">
                    <label class=" kodchasan-regular fs-18">Thumbnail Image</label>
                    <div class="row">
                        <div class=" col-7">
                            <input type="file" wire:model.live.blur='photo' class="form-control" placeholder="Brand Image"
                                accept=".jpg,.png,.jpeg">
                        </div>
                
                        <div class=" col-5">
                            @if ($photo)
                            @php
                            $canPreview = in_array($photo->guessExtension(),['png','jpg','jpeg'])
                            @endphp
                            @if ($canPreview)
                            <img class="up_img" src="{{$photo->temporaryUrl()}}">
                            @endif
                
                            @else
                            <img class="up_img" src="{{asset('storage/'.$update_thumb_img)}}">
                            @endif
                        </div>
                
                
                
                    </div>
                
                    @error('photo')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

                <div class="form-group my-2">
                    <label class=" kodchasan-regular fs-18">Post Excerpt</label>
                    <input type="text" class="form-control" wire:model.live.blur='excerpt' placeholder="excerpt">
                    @error('excerpt')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

                
                <div>
                    <div
                     wire:ignore
                     x-data="{
                                                    content: @entangle('content'),
                                                    endpoint: null
                                                }" x-init="
                                                    endpoint = new Quill($refs.quillEditor,{
                                                        theme:'snow'
                                                    });
                                                    endpoint.root.innerHTML = content;
                                                    endpoint.on('text-change', function(){
                                                       content = endpoint.root.innerHTML;
                                                    });
                    
                                                " class="form-group">
                        <label class=" kodchasan-regular fs-18">Post content</label>
                        <div id="quilContent" x-ref="quillEditor">{!! $content !!}</div>
                    
                    </div>
                    @error('content')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>


                <div class="form-group my-2">
                    <label class=" kodchasan-regular fs-18">Post Active</label>
                    <select wire:model='is_active'>
                        <option>Select</option>
                        <option value="0">Deactive</option>
                        <option value="1">Active</option>
                    </select>
                    @error('is_active')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

                <div class="form-group my-2">
                    <label class=" kodchasan-regular fs-18">Post Pine</label>
                    <select wire:model='pin'>
                        <option>Select</option>
                        <option value="0">UnPin</option>
                        <option value="1">Pin</option>
                    </select>
                    @error('pin')
                    <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                    @enderror
                </div>

                <div class="form-group my-2">
                    @if ($update_id)                        
                        <button wire:click="updatePost" class=" btn btn-secondary">Update</button>
                    @else                        
                        <button wire:click="addPost" class=" btn btn-secondary">Submit</button>
                    @endif
                </div>

            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('quill.load',e=>{
        let quilContent = document.querySelector('#quilContent .ql-editor');
        quilContent.innerHTML = e.detail.content        
    })

</script>