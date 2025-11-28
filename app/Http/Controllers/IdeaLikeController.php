<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use Illuminate\Http\Request;

class IdeaLikeController extends Controller
{
    public function like(Idea $idea)
    {
        $liker = auth()->user();
        $liker->likes()->attach($idea);

        return redirect()->route('dashboard')->with('success', 'Liked successfully');
    }

    public function unlike(Idea $idea)
    {
        $idea->likes()->detach(auth()->user());

        return redirect()->route('dashboard')->with('success', 'Unliked successfully');
    }
}
