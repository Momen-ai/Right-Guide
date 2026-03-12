<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ConsultationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'disease_name' => 'nullable|string|max:255',
            'message' => 'required|string',
            'doctor_id' => 'nullable|exists:doctors,id',
        ]);

        if (empty($validated['disease_name']) && !empty($request->doctor_id)) {
            $doctor = \App\Models\Doctor::find($request->doctor_id);
            $validated['disease_name'] = __('Consultation with :doctor', ['doctor' => $doctor->name]);
        } elseif (empty($validated['disease_name'])) {
            $validated['disease_name'] = __('General Inquiry');
        }

        Consultation::create($validated);

        return redirect()->back()->with('success', __('Your message has been sent successfully.'));
    }
}
