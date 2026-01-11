<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function show(Request $request)
    {
        $serviceId = $request->query('service_id');
        $service = $serviceId ? Service::find($serviceId) : null;

        return Inertia::render('Payment/Checkout', [
            'service' => $service,
            'plan_name' => $request->query('plan', 'Custom Plan'),
            'amount' => $request->query('price', 0),
        ]);
    }

    public function process(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'service_id' => 'nullable|exists:services,id',
        ]);

        // Simulate payment processing delay
        sleep(2);

        $order = Order::create([
            'user_id' => auth()->id(),
            'service_id' => $request->service_id,
            'total_amount' => $request->amount,
            'currency' => 'SAR',
            'status' => 'paid',
            'payment_method' => 'card', // Mock
            'transaction_id' => 'txn_' . Str::random(12),
        ]);

        return redirect()->route('payment.success', ['order' => $order->id]);
    }

    public function success(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return Inertia::render('Payment/Success', [
            'order' => $order->load('service')
        ]);
    }
}
