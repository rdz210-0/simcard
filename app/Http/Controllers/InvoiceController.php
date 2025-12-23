<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class InvoiceController extends Controller
{
    public function index(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // 🔐 invoice hanya untuk order paid
        if ($order->status !== 'paid') {
            return redirect()
                ->route('payment.show', $order->id)
                ->with('error', 'Selesaikan pembayaran terlebih dahulu');
        }

        // eager loading
        $order->load(['items.product', 'shipment', 'payment']);
        return view('invoice', compact('order'));
    }
}
