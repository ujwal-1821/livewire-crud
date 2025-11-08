<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;

class PostsCrud extends Component
{
    use WithPagination;

    public $title = '';
    public $body  = '';

    public $postId = null;
    public $isEdit = false;

    public $search = '';
    public $perPage = 5;

    protected $paginationTheme = 'tailwind';

    protected function rules()
    {
        return [
            'title' => 'required|string|min:3',
            'body'  => 'required|string|min:3|max:100',
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function save()
    {
        $this->validate();

        Post::create([
            'title' => $this->title,
            'body'  => $this->body,
        ]);

        session()->flash('success', 'Post created.');
        $this->resetForm();
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $this->postId = $post->id;
        $this->title  = $post->title;
        $this->body   = $post->body;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        $post = Post::findOrFail($this->postId);
        $post->update([
            'title' => $this->title,
            'body'  => $this->body,
        ]);

        session()->flash('success', 'Post updated.');
        $this->resetForm();
    }

    public function delete($id)
    {
        Post::findOrFail($id)->delete();
        session()->flash('success', 'Post deleted.');
        $this->resetPage();
    }

    public function resetForm()
    {
        $this->reset(['title', 'body', 'postId', 'isEdit']);
        $this->resetValidation();
    }

    public function render()
    {
        $posts = Post::query()
            ->when(
                $this->search,
                fn($q) =>
                $q->where(function ($inner) {
                    $inner->where('title', 'like', '%' . $this->search . '%')
                        ->orWhere('body',  'like', '%' . $this->search . '%');
                })
            )
            ->paginate($this->perPage);

        return view('livewire.posts-crud', ['posts' => $posts]);
    }
}
