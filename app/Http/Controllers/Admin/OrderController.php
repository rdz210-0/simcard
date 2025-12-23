<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $query = Order::with(['user', 'items.product', 'payment', 'shipment'])
            ->orderBy('id', 'desc');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $orders = $query->paginate(15);
        $selectedOrder = null;

        if ($request->has('order_id')) {
            $selectedOrder = Order::with(['user', 'items.product', 'payment', 'shipment', 'user.profile'])
                ->find($request->get('order_id'));
        }

        return view('admin.orders.index', compact('orders', 'selectedOrder', 'status'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'payment', 'shipment', 'user.profile']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string',
            'tracking_number' => 'nullable|string',
        ]);

        $order->update(['status' => $request->status]);

        if ($request->has('tracking_number') && $order->shipment) {
            // Logic to update tracking number in order_shipments table
            // Assuming order_shipments has a tracking_number field or similar
            // If not, we might need a migration, but for now let's just update order status
        }

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
