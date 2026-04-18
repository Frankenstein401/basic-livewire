<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Validate;
use App\Models\Article;
use Livewire\WithFileUploads;

new class extends Component {
    use WithFileUploads;

    #[Validate('required|image|max:2048')]
    public $image;

    #[Validate('required|string')]
    public $title;

    #[Validate('required|string')]
    public $content;
    public $articleId;

    public function mount($id)
    {
        $this->articleId = $id;
    }

    public function store()
    {
        $this->validate();

        $imageName = $this->image->hashName();
        $this->image->storeAs('articles', $imageName, 'public');

        Article::create([
            'title' => $this->title,
            'content' => $this->content,
            'image' => $imageName,
        ]);

        session()->flash('message', 'Article sudah dibuat');

        return redirect()->route('articles.index');
    }

    public function edit()
    {
        // $this->validate();

        $imageName = $this->image->hashName();
        $this->image->storeAs('articles', $imageName, 'public');

        Article::update([
            'title' => $this->title,
            'content' => $this->content,
            'image' => $imageName,
        ]);

        session()->flash('success', 'Article berhasil update');
        return redirect()->route('articles.index');
    }
};
?>

@if (session()->has('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div>
    <form enctype="multipart/form-data" wire:click.prevent="{{ $articleId ? $this->edit() : $this->store() }}">
        <h1>{{ $articleId }}</h1>
        <div class="mb-3">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input wire:model="title" type="text" class="form-control" id=" title">
                @error('title')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label for="formFileSm" class="form-label">Image</label>
                <input wire:model="image" class="form-control form-control-sm" id="formFileSm" type="file">
                @error('image')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3 d-flex flex-column">
                <label for="exampleInputEmail1" class="form-label">Content</label>
                <textarea wire:model="content" name="" id="" rows="3" class="form-control"></textarea>
                @error('content')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
