@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <h1 class="fw-bold mb-4">Pembayaran</h1>

        <div class="card p-4 mb-4">
            <p><strong>Order:</strong> {{ $order->order_number }}</p>
            <p><strong>Total Bayar:</strong>
                Rp {{ number_format($order->grand_total) }}
            </p>
        </div>

        <form action="{{ route('payment.pay', $order->id) }}" method="POST">
            @csrf
            <button class="btn btn-success w-100 fw-bold">
                Bayar Sekarang (Dummy)
            </button>
        </form>
    </div>
@endsection