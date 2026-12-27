<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;
use App\Models\basics;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

new
#[Layout('layouts::admin')]
class extends Component
{
    use WithFileUploads;
    public $logoId;
    public $title;
    public $image;
    public $existingImage;
    public $description;
    public $logo;
    public $type;
    public $set = true;

    // Save new post
    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'type' => 'unique:basics|required|string',
            'description' => 'required|string',
        ]);

        $extension = $this->image->getClientOriginalExtension();
        $customName = $this->type.'.'.$extension;
        $imagePath = $this->image->storeAs('images',$customName, 'public');

        basics::create([
            'title' => $this->title,
            'image' => $imagePath,
            'type' => $this->type,
            'description' => $this->description,
        ]);

        $this->resetForm();

        session()->flash('success', 'Post created successfully!');
    }

    // Load data for editing
    public function edit($id)
    {
        $logo = basics::findOrFail($id);

        $this->logoId = $logo->id;
        $this->title = $logo->title;
        $this->existingImage = $logo->image;
        $this->description = $logo->description;
        $this->type = $logo->type;

        $this->image = null;

        $this->set = true;
    }

    // Update post
    public function update()
    {
        $logo = basics::where('id',$this->logoId)->first();

        Validator::make(
            [
                'title' => $this->title,
                'image' => $this->image,
                'type' => $this->type,
                'description' => $this->description,
            ],
            [
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'type' => ['required',Rule::unique('basics')->ignore($logo->id)],
            'description' => 'required|string',
        ])->validate();

        $imagePath = $logo->image;

        // Replace old image if new image selected
        if ($this->image) {
            if ($logo->image) {
                Storage::disk('public')->delete($logo->image);
            }

            $extension = $this->image->getClientOriginalExtension();
            $customName = $this->type.'.'.$extension;
            $imagePath = $this->image->storeAs('images',$customName, 'public');

            // $imagePath = $this->image->store('images', 'public');

        }

        $logo->update([
            'title' => $this->title,
            'image' => $imagePath,
            'type' => $this->type,
            'description' => $this->description,
        ]);

        $this->resetForm();

        session()->flash('success', 'Post updated successfully!');
    }

    // Reset form
    public function resetForm()
    {
        $this->reset([
            'logoId',
            'title',
            'image',
            'type',
            'existingImage',
            'description',
        ]);

        $this->resetValidation();
    }

    public function cansale(){
        $this->resetForm();
        $this->set = false;
    }

    public function mount(){
        $this->logo = basics::all();
    }
   
};
?>

<section>
    <!-- page title -->
    <livewire:utility.admin.page_title name='Basic' />
    <!-- -/page title -->

    <div class=" row my-2">
        <div class=" col">

            <div class="container py-4">
            
                <h3>Logo</h3>
            
                @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif
                
                {{-- @if ($set)                     --}}
                    <form wire:submit="{{ $logoId ? 'update' : 'save' }}">
                
                        <div class="mb-3">
                            <label>Logo ALT text</label>
                
                            <input type="text" wire:model="title" class="form-control">
                
                            @error('title')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                
                        <div class="mb-3">
                            <label>Logo Image</label>
                
                            <input type="file" wire:model="image" class="form-control" accept="image/*">
                
                            @error('image')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                
                            {{-- Image Preview --}}
                            @if ($image)
                            <div class="mt-3">
                                <p>New Image Preview:</p>
                                <img src="{{ $image->temporaryUrl() }}" width="150" class="img-thumbnail">
                            </div>
                
                            @elseif ($existingImage)
                            <div class="mt-3">
                                <p>Current Image:</p>
                                <img src="{{ Storage::disk('public')->url($existingImage) }}" width="150" class="img-thumbnail">
                            </div>
                            @endif
                
                            <div wire:loading wire:target="image">
                                Uploading image...
                            </div>
                        </div>
                
                        <div class="mb-3">
                            <label>Type</label>
                            
                            <select wire:model.live="type" class="form-control">
                                <option value="">Select One</option>
                                <option value="logo">logo</option>
                                <option value="favicon">favicon</option>
                                <option value="apple-favicon">apple-favicon</option>
                                <option value="32-favicon">32-favicon</option>
                            </select>
                
                            @error('type')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label>Description</label>
                
                            <textarea wire:model="description" class="form-control" rows="4"></textarea>
                
                            @error('description')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                
                        <button type="submit" class="btn btn-primary">
                            {{ $logoId ? 'Update' : 'Save' }}
                        </button>
                
                        @if ($logoId)
                        <button type="button" wire:click="cansale" class="btn btn-secondary">
                            Cancel
                        </button>
                        @endif
                
                    </form>
                {{-- @endif --}}
            
                <hr>
            
                <h4>All Posts</h4>
            
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
            
                    <tbody>
                        @foreach ($logo as $item)
                            
                            <tr wire:key="post-{{ $item->id }}">
                                <td>
                                    @if ($item->image)
                                    <img src="{{ Storage::disk('public')->url($item->image) }}" width="80">
                                    @endif
                                </td>
                
                                <td>{{ $item->title }}</td>
                
                                <td>{{ $item->type }}</td>
                                <td>{{ $item->description }}</td>
                
                                <td>
                                    <button wire:click="edit({{ $item->id }})" class="btn btn-sm btn-warning">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                        
                    </tbody>
                </table>
            
            </div>

        </div>
    </div>


</section>