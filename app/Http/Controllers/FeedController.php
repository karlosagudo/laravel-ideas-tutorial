<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use Illuminate\Http\Request;

class FeedController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = auth()->user();
        $followingIds = $user->followings()->pluck('id');

        $ideas =  Idea::latest()->whereIn('user_id', $followingIds)->paginate(5);

        if (request()->has('search')) {
            $ideas = Idea::where('content', 'like', '%' . request()->get('search') . '%')->orderBy('created_at', 'desc')->paginate(5);
        }

        return view('dashboard', compact('ideas'));
    }
}
