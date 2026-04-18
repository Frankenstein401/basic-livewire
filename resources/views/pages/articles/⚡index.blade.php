<?php

use App\Models\Article;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public function render()
    {
        return $this->view([
            'articles' => Article::latest()->paginate(10),
        ])
            ->layout('layouts::app')
            ->title('Article List');
    }

    public function destroy(int $articleId)
    {
        $article = Article::where('id', $articleId)->first();

        if(!$article) {
            return session()->flash('message', 'Article tidak ditemukan');
        }

        $article->delete();
        return session()->flash('message', 'Artikel berhasil dihapus');
    }
};
?>

<div class="container">
    <div class="d-flex flex-column vh-100">
        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif
        <h1 class=" my-5 text-center">Articles</h1>
        <a href="{{ route('articles.create') }}" wire:navigate class="btn btn-primary mb-3 align-self-start">+ New
            article</a>
        <table class="table table-bordered">
            <thead>
                <tr class="table-dark">
                    <th scope="col">No</th>
                    <th scope="col">Title</th>
                    <th scope="col">Image</th>
                    <th scope="col">Content</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                @foreach ($articles as $article)
                    <tr>
                        <th scope="row">{{ $no++ }}</th>
                        <td>{{ $article->title }}</td>
                        <td><img height="50px" src="{{ asset('storage/articles/' . $article->image) }}"
                                alt="{{ $article->title }}"></td>
                        <td>{{ Str::limit($article->content, 100) }}</td>
                        <td>
                            <a href="/articles/update/{{ $article->id }}" wire:navigate class="btn btn-outline-warning">Edit</a>
                            <button wire:click="destroy({{ $article->id }})" class="btn btn-outline-danger" onclick="confirm('Yakin mau hapus?')">Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
