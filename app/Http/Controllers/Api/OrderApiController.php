<?php

namespace App\Http\Controllers\Api;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrderApiController extends ApiController
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'hospitals_id' => 'required|exists:hospitals,id',
            'specialties_id' => 'required|exists:specialties,id',
            'visit_date' => 'required|date|after:today',
            'next_step' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->error("Validation Error", 422, $validator->errors());
        }

        $order = Order::create([
            'user_id' => auth()->id() ?? 1, // Fallback for testing if no auth
            'hospitals_id' => $request->hospitals_id,
            'specialties_id' => $request->specialties_id,
            'visit_date' => $request->visit_date,
            'next_step' => $request->next_step ?? 'Pending',
        ]);

        return $this->success($order, "Appointment booked successfully", 201);
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', auth()->id())->with(['hospital', 'specialty'])->get();
        return $this->success($orders);
    }
}
