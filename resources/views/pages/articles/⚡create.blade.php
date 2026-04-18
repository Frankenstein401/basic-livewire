<?php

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

    public function render()
    {
        return $this->view()->layout('layouts::app')->title('Create Article');
    }
};
?>

<div class="container-fluid">
    <div class="container">
        <div class="p-5">
            <h1 class="text-center">Add article</h1>
            @livewire('form.formArticle');
        </div>
    </div>
</div>
