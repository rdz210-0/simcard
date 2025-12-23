@extends('layouts.admin')

@section('page-title', 'Detail Pelanggan')

@section('content')
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav class="d-flex align-items-center gap-2 small text-secondary mb-2">
                <a href="{{ route('admin.customers.index') }}" class="text-decoration-none text-secondary">Kelola Pelanggan</a>
                <span>/</span>
                <span class="text-dark">Detail Pelanggan</span>
            </nav>
            <h4 class="fw-bold mb-0">Detail Pelanggan</h4>
        </div>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">
            <span class="material-symbols-outlined me-1" style="font-size: 18px;">arrow_back</span>
            Kembali
        </a>
    </div>

    <div class="row g-4">
        <!-- Customer Info -->
        <div class="col-lg-4">
            <div class="bg-white rounded-3 border p-4">
                <div class="text-center mb-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold mx-auto mb-3" 
                         style="width: 80px; height: 80px; font-size: 24px; background-color: #{{ substr(md5($customer->email), 0, 6) }};">
                        {{ strtoupper(substr($customer->name, 0, 2)) }}
                    </div>
                    <h5 class="fw-bold mb-1">{{ $customer->name }}</h5>
                    <p class="text-secondary mb-0">Pelanggan #{{ $customer->id }}</p>
                </div>

                <div class="border-top pt-4">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-secondary">Email</span>
                        <span class="fw-medium">{{ $customer->email }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-secondary">Telepon</span>
                        <span class="fw-medium">{{ $customer->phone ?? '-' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-secondary">Terdaftar</span>
                        <span class="fw-medium">{{ $customer->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary">Email Verified</span>
                        @if($customer->email_verified_at)
                            <span class="badge bg-success-subtle text-success">Terverifikasi</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning">Belum</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Cart Items -->
        <div class="col-lg-8">
            <div class="bg-white rounded-3 border overflow-hidden">
                <div class="p-4 border-bottom">
                    <h5 class="fw-bold mb-0 d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary">shopping_cart</span>
                        Keranjang Belanja
                    </h5>
                </div>

                @if($customer->cartItems->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3 text-secondary small text-uppercase">Produk</th>
                                <th class="px-4 py-3 text-secondary small text-uppercase">Harga</th>
                                <th class="px-4 py-3 text-secondary small text-uppercase">Qty</th>
                                <th class="px-4 py-3 text-secondary small text-uppercase">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customer->cartItems as $item)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded overflow-hidden bg-light" style="width: 48px; height: 48px;">
                                                @if($item->product && $item->product->thumbnail)
                                                    <img src="{{ $item->product->thumbnail->file_path }}" alt="{{ $item->product->name }}" class="w-100 h-100 object-fit-cover">
                                                @else
                                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-secondary">
                                                        <span class="material-symbols-outlined">image</span>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <h6 class="fw-semibold mb-0 small">{{ $item->product->name ?? 'Produk Dihapus' }}</h6>
                                                <p class="text-secondary mb-0" style="font-size: 12px;">{{ $item->product->operator ?? '' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-secondary">Rp {{ number_format($item->product->base_price ?? 0, 0, ',', '.') }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="fw-medium">{{ $item->quantity }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="fw-bold text-primary">Rp {{ number_format(($item->product->base_price ?? 0) * $item->quantity, 0, ',', '.') }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4 bg-light border-top">
                    <div class="d-flex justify-content-end">
                        <div class="text-end">
                            <span class="text-secondary">Total Keranjang</span>
                            <h4 class="fw-bold text-primary mb-0">
                                Rp {{ number_format($customer->cartItems->sum(function($item) { return ($item->product->base_price ?? 0) * $item->quantity; }), 0, ',', '.') }}
                            </h4>
                        </div>
                    </div>
                </div>
                @else
                <div class="p-5 text-center">
                    <span class="material-symbols-outlined text-secondary mb-2" style="font-size: 48px;">shopping_cart</span>
                    <p class="text-secondary mb-0">Keranjang pelanggan ini kosong.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
@endsection
