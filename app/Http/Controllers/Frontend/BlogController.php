<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::where('is_published', true)
            ->latest('published_at')
            ->paginate(9);
        return view('frontend.blogs.index', compact('blogs'));
    }

    public function show(Blog $blog)
    {
        if (!$blog->is_published) {
            abort(404);
        }
        $blog->increment('views');
        return view('frontend.blogs.show', compact('blog'));
    }
}