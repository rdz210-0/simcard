<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Order $order)
    {
        if ($order->status !== 'pending') {
            return redirect()->route('invoice', $order->id);
        }

        return view('payment.index', compact('order'));
    }
    public function pay(Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'Order sudah diproses');
        }

        DB::transaction(function () use ($order) {

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => 'dummy',
                'payment_ref' => 'DUMMY-' . time(),
                'amount' => $order->grand_total,
                'status' => 'paid',
            ]);

            $order->update([
                'status' => 'paid'
            ]);
        });

        return redirect()->route('invoice', $order->id);
    }
}
