<?php

namespace App\Http\Controllers\Api;

use App\Models\Hospital;
use Illuminate\Http\Request;

class HospitalApiController extends ApiController
{
    public function index()
    {
        $hospitals = Hospital::with(['image', 'specialty'])->withCount('doctors')->get();
        return $this->success($hospitals);
    }

    public function show(Hospital $hospital)
    {
        $hospital->load(['image', 'specialty', 'doctors.image', 'offers']);
        return $this->success($hospital);
    }
}
