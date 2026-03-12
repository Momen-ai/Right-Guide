<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function doctors()
    {
        $doctors = Doctor::with(['specialty', 'image'])->get();
        $specialties = \App\Models\Specialty::all();
        return view('doctors', compact('doctors', 'specialties'));
    }

    public function doctorDetails(Doctor $doctor)
    {
        $doctor->load(['specialty', 'image', 'hospital']);
        return view('doctor-details', compact('doctor'));
    }
}
