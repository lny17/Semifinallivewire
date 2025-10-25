<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $isCreating = false;
    public $isEditing = false;

    // Form fields
    public $postId;
    public $title;
    public $content;

    // Show create form
    public function showForm()
    {
        $this->reset(['title', 'content', 'isEditing', 'postId']);
        $this->isCreating = true;
    }

    // Hide all forms
    public function hideForm()
    {
        $this->reset(['title', 'content', 'isCreating', 'isEditing', 'postId']);
    }

    // Create a new post
    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Post::create([
            'title' => $this->title,
            'content' => $this->content,
            'author' => Auth::user()->name, // Automatically get logged-in user's name
        ]);

        session()->flash('success', 'Post created successfully!');
        $this->hideForm();
    }

    // Edit an existing post
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $this->postId = $post->id;
        $this->title = $post->title;
        $this->content = $post->content;

        $this->isEditing = true;
        $this->isCreating = false;
    }

    // Update post
    public function update()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post = Post::findOrFail($this->postId);
        $post->update([
            'title' => $this->title,
            'content' => $this->content,
            'author' => Auth::user()->name, // Keep author synced with logged-in user
        ]);

        session()->flash('success', 'Post updated successfully!');
        $this->hideForm();
    }

    // Delete post
    public function delete($id)
    {
        Post::findOrFail($id)->delete();
        session()->flash('success', 'Post deleted successfully!');
    }

    // Toggle archive/unarchive
    public function toggleArchive($id)
    {
        $post = Post::findOrFail($id);
        $post->is_archived = !$post->is_archived;
        $post->save();

        $action = $post->is_archived ? 'archived' : 'unarchived';
        session()->flash('success', "Post {$action} successfully!");
    }

    // Render view
    public function render()
    {
        $posts = Post::latest()->get();

        return view('livewire.posts.index', [
            'posts' => $posts,
        ]);
    }
}
