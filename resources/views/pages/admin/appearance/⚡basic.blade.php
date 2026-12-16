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
    public $set = true;

    // Save new post
    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'required|string',
        ]);

        $imagePath = $this->image->store('images', 'public');

        basics::create([
            'title' => $this->title,
            'image' => $imagePath,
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

        $this->image = null;

        $this->set = true;
    }

    // Update post
    public function update()
    {
        $logo = basics::findOrFail($this->logoId);

        $this->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'required|string',
        ]);

        $imagePath = $logo->image;

        // Replace old image if new image selected
        if ($this->image) {

            $imagePath = $this->image->store('images', 'public');

            if ($logo->image) {
                Storage::disk('public')->delete($logo->image);
            }
        }

        $logo->update([
            'title' => $this->title,
            'image' => $imagePath,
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
        if ($this->logo = basics::first()) {
            $this->set = false;
        }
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
                
                @if ($set)                    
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
                @endif
            
                <hr>
            
                <h4>All Posts</h4>
            
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
            
                    <tbody>
                        @if ($logo)
                        <tr wire:key="post-{{ $logo->id }}">
                            <td>
                                @if ($logo->image)
                                <img src="{{ Storage::disk('public')->url($logo->image) }}" width="80">
                                @endif
                            </td>
            
                            <td>{{ $logo->title }}</td>
            
                            <td>{{ $logo->description }}</td>
            
                            <td>
                                <button wire:click="edit({{ $logo->id }})" class="btn btn-sm btn-warning">
                                    Edit
                                </button>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            
            </div>

        </div>
    </div>


</section>