<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use App\Models\Comment;

class Comments extends Component
{
    public $model;
    public $newComment = '';
    public $editingCommentId = null;
    public $editingCommentBody = '';

    protected $rules = [
        'newComment' => 'required|min:3|max:1000',
    ];

    public function mount($model)
    {
        $this->model = $model;
    }

    public function addComment()
    {
        $this->validate();

        if (Auth::check()) {
            $comment = new Comment([
                'body' => $this->newComment,
                'user_id' => Auth::id(),
            ]);

            $this->model->comments()->save($comment);

            $this->newComment = '';
            session()->flash('message', 'Comment added successfully!');
        } else {
            session()->flash('error', 'You must be logged in to comment.');
        }
    }

    public function editComment($commentId)
    {
        $comment = Comment::find($commentId);

        if ($comment && $comment->user_id === Auth::id()) {
            $this->editingCommentId = $commentId;
            $this->editingCommentBody = $comment->body;
        }
    }

    public function updateComment()
    {
        $this->validate([
            'editingCommentBody' => 'required|min:3|max:1000',
        ]);

        $comment = Comment::find($this->editingCommentId);

        if ($comment && $comment->user_id === Auth::id()) {
            $comment->update(['body' => $this->editingCommentBody]);
            $this->cancelEdit();
            session()->flash('message', 'Comment updated successfully!');
        }
    }

    public function cancelEdit()
    {
        $this->editingCommentId = null;
        $this->editingCommentBody = '';
    }

    public function deleteComment($commentId)
    {
        $comment = Comment::find($commentId);

        if ($comment && $comment->user_id === Auth::id()) {
            $comment->delete();
            session()->flash('message', 'Comment deleted successfully!');
        }
    }

    public function render()
    {
        $comments = $this->model->comments()
            ->with(['user', 'replies.user', 'likes'])
            ->whereNull('parent_id')
            ->latest()
            ->paginate(10);

        return view('livewire.comments', compact('comments'));
    }
}
