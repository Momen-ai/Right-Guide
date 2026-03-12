<?php

namespace App\Http\Controllers\Api;

use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ConsultationApiController extends ApiController
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string',
            'disease_name' => 'required|string|max:255',
            'message' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->error("Validation Error", 422, $validator->errors());
        }

        $consultation = Consultation::create($request->all());

        return $this->success($consultation, "Consultation submitted successfully", 201);
    }
}
