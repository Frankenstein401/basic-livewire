<?php

use App\Models\Article;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;

new class extends Component {
    use WithFileUploads;
    #[Validate('required|image|max:2048')]
    public $image;
    #[Validate('required|string')]
    public $title;
    #[Validate('required|string')]
    public $content;

    public $id;

    public function mount($articleId)
    {
        $this->id = $articleId;
    }

    public function edit()
    {
        $this->validate();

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

<div>
    <livewire:form.formArticle :id="$id" />
</div>
