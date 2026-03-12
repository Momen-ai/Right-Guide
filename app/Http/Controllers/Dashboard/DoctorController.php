<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Specialty;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;


use App\Http\Requests\Dashboard\Doctor\StoreDoctorRequest;
use App\Http\Requests\Dashboard\Doctor\UpdateDoctorRequest;
use App\Services\ImageService;


class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctors = Doctor::with(['specialty', 'image'])->get();
        return view('admin.doctors.index', compact('doctors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $specialties = Specialty::all();
        return view('admin.doctors.create', compact('specialties'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDoctorRequest $request)
    {
        $validated = $request->validated();
        $doctor = Doctor::create(Arr::except($validated, ['image']));

        if ($request->hasFile('image')) {
            $path = ImageService::upload($request->file('image'), 'doctors');
            $doctor->image()->create(['image_path' => $path]);
        }

        return redirect()->route('dashboard.doctor.index')->with('success', 'تمت الاضافة بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(Doctor $doctor)
    {
        return view('admin.doctors.show', compact('doctor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Doctor $doctor)
    {
        $specialties = Specialty::all();
        return view('admin.doctors.edit', compact('doctor', 'specialties'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDoctorRequest $request, Doctor $doctor)
    {
        $validated = $request->validated();
        $doctor->update(Arr::except($validated, ['image']));

        if ($request->hasFile('image')) {
            $oldPath = $doctor->image ? $doctor->image->image_path : null;
            $newPath = ImageService::update($request->file('image'), 'doctors', $oldPath);

            $doctor->image()->updateOrCreate(
                ['imageable_id' => $doctor->id, 'imageable_type' => Doctor::class],
                ['image_path' => $newPath]
            );
        }

        return redirect()->route('dashboard.doctor.index')->with('success', 'تم تحديث بيانات الطبيب بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Doctor $doctor)
    {
        if ($doctor->image) {
            ImageService::delete($doctor->image->image_path);
            $doctor->image->delete();
        }

        $doctor->delete();

        return redirect()->route('dashboard.doctor.index')->with('success', 'تم الحذف بنجاح');
    }

}

