<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Idea;

use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Idea $idea)
    {
        $validated = request()->validate([
            'content' => 'required|string|min:5|max:240',
        ]);
        $validated['user_id'] = auth()->id();
        $validated['idea_id'] = $idea->id;


        Comment::create($validated);


        return redirect()->route('ideas.show', $idea->id)->with('success', 'Comment created successfully');
    }
}
