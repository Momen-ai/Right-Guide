<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Specialty;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;


use App\Http\Requests\Dashboard\Specialty\StoreSpecialtyRequest;
use App\Http\Requests\Dashboard\Specialty\UpdateSpecialtyRequest;
use App\Services\ImageService;


class SpecialtyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $specialties = Specialty::with('image')->get();
        return view('admin.specialties.index', compact('specialties'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.specialties.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSpecialtyRequest $request)
    {
        $validated = $request->validated();
        $specialty = Specialty::create(Arr::except($validated, ['image']));

        if ($request->hasFile('image')) {
            $path = ImageService::upload($request->file('image'), 'specialties');
            $specialty->image()->create(['image_path' => $path]);
        }

        return redirect()->route('dashboard.specialty.index')->with('success', 'تمت الاضافة بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(Specialty $specialty)
    {
        return view('admin.specialties.show', compact('specialty'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Specialty $specialty)
    {
        return view('admin.specialties.edit', compact('specialty'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSpecialtyRequest $request, Specialty $specialty)
    {
        $validated = $request->validated();
        $specialty->update(Arr::except($validated, ['image']));

        if ($request->hasFile('image')) {
            $oldPath = $specialty->image ? $specialty->image->image_path : null;
            $newPath = ImageService::update($request->file('image'), 'specialties', $oldPath);

            $specialty->image()->updateOrCreate(
                ['imageable_id' => $specialty->id, 'imageable_type' => Specialty::class],
                ['image_path' => $newPath]
            );
        }

        return redirect()->route('dashboard.specialty.index')->with('success', 'تم تحديث بيانات التخصص بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Specialty $specialty)
    {
        if ($specialty->image) {
            ImageService::delete($specialty->image->image_path);
            $specialty->image->delete();
        }

        $specialty->delete();

        return redirect()->route('dashboard.specialty.index')->with('success', 'تم الحذف بنجاح');
    }

}

