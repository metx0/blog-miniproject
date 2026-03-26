<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()->latest()->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function show(Post $post): View
    {
        return view('blog.show', compact('post'));
    }
}
