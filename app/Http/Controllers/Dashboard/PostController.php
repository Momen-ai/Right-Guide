<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Specialty;
use App\Models\Category;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;


use App\Http\Requests\Dashboard\Post\StorePostRequest;
use App\Http\Requests\Dashboard\Post\UpdatePostRequest;
use App\Services\ImageService;


class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['specialty', 'category', 'image'])->get();
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $specialties = Specialty::all();
        $categories  = Category::all();

        return view('admin.posts.create', compact('specialties', 'categories'));
    }

    public function store(StorePostRequest $request)
    {
        $validated = $request->validated();
        $post = Post::create(Arr::except($validated, ['image']));

        if ($request->hasFile('image')) {
            $path = ImageService::upload($request->file('image'), 'posts');
            $post->image()->create(['image_path' => $path]);
        }

        return redirect()->route('dashboard.post.index')->with('success', 'تمت الاضافة بنجاح');
    }

    public function show(Post $post)
    {
        return view('admin.posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $specialties = Specialty::all();
        $categories  = Category::all();

        return view('admin.posts.edit', compact('post', 'specialties', 'categories'));
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        $validated = $request->validated();
        $post->update(Arr::except($validated, ['image']));

        if ($request->hasFile('image')) {
            $oldPath = $post->image ? $post->image->image_path : null;
            $newPath = ImageService::update($request->file('image'), 'posts', $oldPath);

            $post->image()->updateOrCreate(
                ['imageable_id' => $post->id, 'imageable_type' => Post::class],
                ['image_path' => $newPath]
            );
        }

        return redirect()->route('dashboard.post.index')->with('success', 'تم تحديث البيانات بنجاح');
    }

    public function destroy(Post $post)
    {
        if ($post->image) {
            ImageService::delete($post->image->image_path);
            $post->image->delete();
        }

        $post->delete();

        return redirect()->route('dashboard.post.index')->with('success', 'تم الحذف بنجاح');
    }

}

