<?php

namespace App\Http\Controllers;

use App\Models\Blog;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderBy('created_at','desc')->paginate(9);
        return view('blogs', compact('blogs')); // your public blade: resources/views/blogs.blade.php
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        return view('blogs.show', compact('blog')); // create resources/views/blogs/show.blade.php
    }
}
