<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    function blog()
    {
        $blogs = Post::with(['specialty', 'image'])->latest()->get()->groupBy('specialty.name');

        return view('blog', compact('blogs'));
    }

    public function blogDetails(Post $blog)
    {
        $blog->load(['specialty', 'image']);

        $latestBlogs = Post::with(['image', 'specialty'])
            ->where('id', '!=', $blog->id)
            ->latest()
            ->take(4)
            ->get();


        $relatedBlogs = Post::with('image')
            ->where('specialty_id', $blog->specialty_id)
            ->where('id', '!=', $blog->id)
            ->latest()
            ->take(3)
            ->get();

        $readMoreBlogs = Post::with('image', 'specialty')
            ->where('id', '!=', $blog->id)
            ->latest()
            ->take(3)
            ->get();

        return view('blog-details', compact('blog', 'latestBlogs' , 'relatedBlogs', 'readMoreBlogs'));
    }
    //
}
