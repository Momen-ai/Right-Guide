<?php

namespace App\Http\Controllers\Api;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorApiController extends ApiController
{
    public function index()
    {
        $doctors = Doctor::with(['image', 'specialty', 'hospital.image'])->get();
        return $this->success($doctors);
    }

    public function show(Doctor $doctor)
    {
        $doctor->load(['image', 'specialty', 'hospital.image', 'offers']);
        return $this->success($doctor);
    }
}
