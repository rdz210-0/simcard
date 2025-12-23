<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderShipment;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Auth::user()
            ->cartItems()
            ->with('product.thumbnail')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Keranjang kosong');
        }

        $subtotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->base_price;
        });

        return view('checkout', compact('cartItems', 'subtotal'));
    }

    public function shippingCost(Request $request)
    {
        $request->validate([
            'courier' => 'required|string',
        ]);

        $shipping = match ($request->courier) {
            'jne' => [
                'courier' => 'jne',
                'service' => 'REG',
                'etd' => 3,
                'cost' => 20000
            ],
            'jnt' => [
                'courier' => 'jnt',
                'service' => 'REG',
                'etd' => 2,
                'cost' => 30000
            ],
            default => [
                'courier' => 'unknown',
                'service' => '-',
                'etd' => 0,
                'cost' => 0
            ]
        };

        return response()->json($shipping);
    }
    public function confirm(Request $request)
    {
        $request->validate([
            'courier' => 'required|string',
            'shipping_cost' => 'required|numeric|min:0',
            'service' => 'required|string',
            'etd' => 'required|numeric',
        ]);

        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Keranjang kosong');
        }

        $order = null; // 👈 PENTING

        DB::transaction(function () use ($request, $cartItems, &$order) {

            $subtotal = $cartItems->sum(function ($item) {
                return $item->quantity * $item->product->base_price;
            });

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'subtotal' => $subtotal,
                'shipping_cost' => $request->shipping_cost,
                'grand_total' => $subtotal + $request->shipping_cost,
                'status' => 'pending',
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'price' => $item->product->base_price,
                    'quantity' => $item->quantity,
                    'total' => $item->quantity * $item->product->base_price,
                ]);
            }

            OrderShipment::create([
                'order_id' => $order->id,
                'courier' => $request->courier,
                'service' => $request->service,
                'etd' => $request->etd,
                'cost' => $request->shipping_cost,
            ]);

            // 🧹 Kosongkan cart
            CartItem::where('user_id', Auth::id())->delete();
        });

        // ✅ sekarang $order SUDAH ADA
        return redirect()->route('payment.show', $order->id)
            ->with('success', 'Order berhasil dibuat, silakan lanjutkan pembayaran');
    }

}
