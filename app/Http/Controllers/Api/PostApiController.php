<?php

namespace App\Http\Controllers\Api;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class PostApiController extends ApiController
{
    public function index()
    {
        $posts = Post::with(['image', 'category', 'specialty'])->latest()->get();
        return $this->success($posts);
    }

    public function show(Post $post)
    {
        $post->load(['image', 'category', 'specialty']);
        return $this->success($post);
    }

    public function categories()
    {
        $categories = Category::all();
        return $this->success($categories);
    }
}
