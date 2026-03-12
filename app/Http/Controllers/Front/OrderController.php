<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Hospital;
use App\Models\Specialty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $hospitals = Hospital::all();
        $specialties = Specialty::all();
        return view('order', compact('hospitals', 'specialties'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'hospitals_id' => 'required|exists:hospitals,id',
            'specialties_id' => 'required|exists:specialties,id',
            'visit_date' => 'required|date|after:today',
            'next_step' => 'nullable|string|max:255',
        ]);

        $validated['user_id'] = Auth::id();

        Order::create($validated);

        return redirect()->route('order.success')->with('success', __('Your appointment has been booked.'));
    }

    public function success()
    {
        return view('request-details');
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['hospital', 'specialty'])
            ->latest()
            ->get();

        return view('profile', compact('orders'));
    }

    public function orderDetails(Order $order)
    {
        // Ensure the order belongs to the user
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['hospital', 'specialty']);
        return view('request-details', compact('order'));
    }

    public function profile()
    {
        return view('user-info');
    }

    public function destroy(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->delete();

        return redirect()->back()->with('success', __('Order has been deleted.'));
    }
}
