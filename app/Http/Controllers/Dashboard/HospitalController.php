<?php

namespace App\Http\Controllers\Dashboard;

use Exception;
use App\Models\User;
use App\Models\Hospital;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Notifications\HospitalCreated;


use App\Http\Requests\Dashboard\Hospital\StoreHospitalRequest;
use App\Http\Requests\Dashboard\Hospital\UpdateHospitalRequest;
use App\Services\ImageService;


class HospitalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $hospitals = Hospital::with('image')->get();
        return view('admin.hospitals.index', compact('hospitals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.hospitals.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreHospitalRequest $request)
    {
        $validated = $request->validated();
        $hospital = Hospital::create(Arr::except($validated, ['image']));

        if ($request->hasFile('image')) {
            $path = ImageService::upload($request->file('image'), 'hospitals');
            $hospital->image()->create(['image_path' => $path]);
        }

        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new HospitalCreated());
        }

        return redirect()->route('dashboard.hospital.index')->with('success', 'تمت الاضافة بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(Hospital $hospital)
    {
        return view('admin.hospitals.show', compact('hospital'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hospital $hospital)
    {
        return view('admin.hospitals.edit', compact('hospital'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateHospitalRequest $request, Hospital $hospital)
    {
        $validated = $request->validated();
        $hospital->update(Arr::except($validated, ['image']));

        if ($request->hasFile('image')) {
            $oldPath = $hospital->image ? $hospital->image->image_path : null;
            $newPath = ImageService::update($request->file('image'), 'hospitals', $oldPath);

            $hospital->image()->updateOrCreate(
                ['imageable_id' => $hospital->id, 'imageable_type' => Hospital::class],
                ['image_path' => $newPath]
            );
        }

        return redirect()->route('dashboard.hospital.index')->with('success', 'تم تحديث بيانات المستشفى بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hospital $hospital)
    {
        if ($hospital->image) {
            ImageService::delete($hospital->image->image_path);
            $hospital->image->delete();
        }
        
        $hospital->delete();

        return redirect()->route('dashboard.hospital.index')->with('success', 'تم الحذف بنجاح');
    }

}

