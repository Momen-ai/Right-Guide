<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Hospital;
use App\Models\Doctor;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::with(['hospital', 'doctor'])->get();
        return view('admin.offers.index', compact('offers'));
    }

    public function create()
    {
        $hospitals = Hospital::all();
        $doctors = Doctor::all();
        return view('admin.offers.create', compact('hospitals', 'doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'Original_price' => 'required|numeric',
            'Discount_percentage' => 'required|string',
            'hospitals_id' => 'required|exists:hospitals,id',
            'doctors_id' => 'required|exists:doctors,id',
        ]);

        Offer::create($validated);

        return redirect()->route('dashboard.offer.index')->with('success', 'Offer created successfully');
    }

    public function edit(Offer $offer)
    {
        $hospitals = Hospital::all();
        $doctors = Doctor::all();
        return view('admin.offers.edit', compact('offer', 'hospitals', 'doctors'));
    }

    public function update(Request $request, Offer $offer)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'Original_price' => 'required|numeric',
            'Discount_percentage' => 'required|string',
            'hospitals_id' => 'required|exists:hospitals,id',
            'doctors_id' => 'required|exists:doctors,id',
        ]);

        $offer->update($validated);

        return redirect()->route('dashboard.offer.index')->with('success', 'Offer updated successfully');
    }

    public function destroy(Offer $offer)
    {
        $offer->delete();
        return redirect()->route('dashboard.offer.index')->with('success', 'Offer deleted successfully');
    }
}
