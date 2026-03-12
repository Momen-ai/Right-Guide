<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;


use App\Http\Requests\Dashboard\User\StoreUserRequest;
use App\Http\Requests\Dashboard\User\UpdateUserRequest;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('image')->get();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();
        $validated['password'] = Hash::make($validated['password']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path =  $image->store('users', 'store');
        }

        $user = User::create(Arr::except($validated, ['image']));

        if (isset($path)) {
            $user->image()->create([
                'image_path' => $path
            ]);
        }

        return redirect()->route('dashboard.user.index')->with('success', 'تمت الاضافة بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $validated = $request->validated();

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        if ($request->hasFile('image')) {
            $newImage = $request->file('image');
            $newPath  = $newImage->store('users', 'store');

            if ($user->image) {
                $oldPath = public_path('image/' . $user->image->image_path);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
                $user->image->update([
                    'image_path' => $newPath
                ]);
            } else {
                $user->image()->create([
                    'image_path' => $newPath
                ]);
            }
        }

        if ($request->has('remove_image') && $user->image) {
            $oldPath = public_path('image/' . $user->image->image_path);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
            $user->image->delete();
        }

        $user->update(Arr::except($validated, ['image']));

        return redirect()->route('dashboard.user.index')->with('success', 'تم تحديث بيانات المستخدم بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->image) {
            $oldPath = public_path('image/' . $user->image->image_path);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
            $user->image->delete();
        }
        
        $user->delete();

        return redirect()->route('dashboard.user.index')->with('success', 'تم الحذف بنجاح');
    }
}

