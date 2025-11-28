<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $ideas =  Idea::latest()->paginate(5);

        if (request()->has('search')) {
            $ideas = Idea::where('content', 'like', '%' . request()->get('search') . '%')->orderBy('created_at', 'desc')->paginate(5);
        }

        return view('dashboard', compact('ideas'));
    }
}
