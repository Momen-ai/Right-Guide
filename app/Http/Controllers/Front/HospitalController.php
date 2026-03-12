<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Hospital;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    public function hospitals()
    {
        $hospitals = Hospital::with(['specialty', 'image'])->latest()->withCount('doctors')->paginate(10);
        $specialties = \App\Models\Specialty::all();
        return view('hospitals', compact('hospitals', 'specialties'));
    }

    public function hospitalDetails(Hospital $hospital)
    {
        $hospital->load(['doctors.image', 'specialty', 'image', 'offers']);

        $otherHospitals = Hospital::where('id', '!=', $hospital->id)
            ->with('image')
            ->take(3)
            ->get();

        return view('hospital-details', compact('hospital', 'otherHospitals'));
    }

    //
}
