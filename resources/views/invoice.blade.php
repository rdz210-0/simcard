@extends('layouts.app')

@section('content')
    <div class="container-xl py-5" style="max-width: 1280px;">
        <!-- Breadcrumbs -->
        <nav class="d-flex align-items-center small text-secondary mb-4">
            <a href="{{ route('home') }}" class="text-decoration-none text-secondary hover-text-primary">Beranda</a>
            <span class="mx-2 text-secondary-emphasis">/</span>
            <a href="#" class="text-decoration-none text-secondary hover-text-primary">Pesanan Saya</a>
            <span class="mx-2 text-secondary-emphasis">/</span>
            <span class="fw-semibold text-dark">#INV-2023001</span>
        </nav>

        <div class="row g-4">
            <!-- Left Column: Order Details -->
            <div class="col-lg-8">
                <div class="d-flex flex-column gap-4">
                    <!-- Header -->
                    <div class="card border border-light-subtle shadow-sm rounded-xl">
                        <div
                            class="card-body p-4 d-flex flex-column flex-sm-row justify-content-between align-items-start gap-3">
                            <div>
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <h1 class="h3 fw-bold text-dark mb-0">Invoice #INV-2023001</h1>
                                    <span
                                        class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill fw-semibold">Dikirim</span>
                                </div>
                                <p class="text-secondary small mb-0">Dibuat pada 20 Oktober 2023 • 14:30 WIB</p>
                            </div>
                        </div>
                    </div>

                    <!-- Status Tracker -->
                    <div class="card border border-light-subtle shadow-sm rounded-xl overflow-hidden">
                        <div class="card-body p-5 overflow-x-auto">
                            <div class="position-relative d-flex justify-content-between text-center"
                                style="min-width: 500px;">
                                <!-- Progress Bar Background -->
                                <div class="position-absolute top-0 start-0 w-100 bg-secondary-subtle"
                                    style="height: 2px; top: 20px; z-index: 0;"></div>
                                <!-- Progress Bar Active -->
                                <div class="position-absolute top-0 start-0 bg-primary"
                                    style="height: 2px; top: 20px; z-index: 0; width: 66%;"></div>

                                <!-- Step 1 -->
                                <div class="position-relative z-1 d-flex flex-column align-items-center bg-transparent">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm mb-2"
                                        style="width: 40px; height: 40px;">
                                        <span class="material-symbols-outlined fs-5">edit_document</span>
                                    </div>
                                    <span class="fw-bold text-dark small">Dibuat</span>
                                    <span class="text-secondary small" style="font-size: 0.75rem;">20 Okt, 14:30</span>
                                </div>

                                <!-- Step 2 -->
                                <div class="position-relative z-1 d-flex flex-column align-items-center bg-transparent">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm mb-2"
                                        style="width: 40px; height: 40px;">
                                        <span class="material-symbols-outlined fs-5">payments</span>
                                    </div>
                                    <span class="fw-bold text-dark small">Dibayar</span>
                                    <span class="text-secondary small" style="font-size: 0.75rem;">20 Okt, 15:45</span>
                                </div>

                                <!-- Step 3 (Active) -->
                                <div class="position-relative z-1 d-flex flex-column align-items-center bg-transparent">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-lg ring-4 ring-primary-subtle mb-2"
                                        style="width: 40px; height: 40px;">
                                        <span class="material-symbols-outlined fs-5">local_shipping</span>
                                    </div>
                                    <span class="fw-bold text-primary small">Dikirim</span>
                                    <span class="text-secondary small" style="font-size: 0.75rem;">21 Okt, 09:00</span>
                                </div>

                                <!-- Step 4 -->
                                <div class="position-relative z-1 d-flex flex-column align-items-center bg-transparent">
                                    <div class="rounded-circle bg-body-secondary border border-2 border-light-subtle text-secondary d-flex align-items-center justify-content-center mb-2"
                                        style="width: 40px; height: 40px;">
                                        <span class="material-symbols-outlined fs-5">check_circle</span>
                                    </div>
                                    <span class="fw-medium text-secondary small">Selesai</span>
                                    <span class="text-secondary small" style="font-size: 0.75rem;">Estimasi 23 Okt</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="card border border-light-subtle shadow-sm rounded-xl overflow-hidden">
                        <div class="card-header bg-white border-bottom px-4 py-3">
                            <h3 class="h6 fw-bold text-dark mb-0">Rincian Produk</h3>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="bg-body-secondary text-secondary small">
                                    <tr>
                                        <th class="px-4 py-3 border-0 fw-semibold">Produk</th>
                                        <th class="px-4 py-3 border-0 fw-semibold text-end">Harga Satuan</th>
                                        <th class="px-4 py-3 border-0 fw-semibold text-center">Qty</th>
                                        <th class="px-4 py-3 border-0 fw-semibold text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="border-top-0">
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td class="px-4 py-3">
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="rounded bg-body-tertiary flex-shrink-0"
                                                        style="width: 48px; height: 48px; background-image: url('{{ $item->product->thumbnail->file_path }}'); background-size: cover; background-position: center;">
                                                    </div>
                                                    <div>
                                                        <p class="fw-medium text-dark mb-0 small">{{ $item->product->name }}
                                                        </p>
                                                        <p class="text-secondary small mb-0" style="font-size: 0.75rem;">Batch
                                                            Exp: Des 2024</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-end text-secondary small">Rp
                                                {{ number_format($item->product->base_price) }}</td>
                                            <td class="px-4 py-3 text-center text-dark fw-medium small">{{ $item->quantity }}
                                            </td>
                                            <td class="px-4 py-3 text-end text-dark fw-bold small">Rp
                                                {{ number_format($item->quantity * $item->product->base_price) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Info Grid -->
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card border border-light-subtle shadow-sm rounded-xl h-100">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center gap-2 mb-4">
                                        <div
                                            class="p-2 rounded bg-primary-subtle text-primary d-flex align-items-center justify-content-center">
                                            <span class="material-symbols-outlined fs-5">person</span>
                                        </div>
                                        <h4 class="h6 fw-bold text-dark mb-0">Info Pembeli</h4>
                                    </div>
                                    <div class="d-flex flex-column gap-3">
                                        <div class="border-bottom border-light-subtle pb-3">
                                            <p class="text-uppercase text-secondary fw-semibold mb-1"
                                                style="font-size: 0.7rem;">Nama</p>
                                            <p class="text-dark fw-medium small mb-0">Budi Santoso</p>
                                        </div>
                                        <div class="border-bottom border-light-subtle pb-3">
                                            <p class="text-uppercase text-secondary fw-semibold mb-1"
                                                style="font-size: 0.7rem;">Perusahaan</p>
                                            <p class="text-dark fw-medium small mb-0">Berkah Cell Abadi</p>
                                        </div>
                                        <div class="border-bottom border-light-subtle pb-3">
                                            <p class="text-uppercase text-secondary fw-semibold mb-1"
                                                style="font-size: 0.7rem;">Email</p>
                                            <p class="text-dark fw-medium small mb-0">budi@berkahcell.com</p>
                                        </div>
                                        <div>
                                            <p class="text-uppercase text-secondary fw-semibold mb-1"
                                                style="font-size: 0.7rem;">Telepon</p>
                                            <p class="text-dark fw-medium small mb-0">0812-3456-7890</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border border-light-subtle shadow-sm rounded-xl h-100">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center gap-2 mb-4">
                                        <div
                                            class="p-2 rounded bg-primary-subtle text-primary d-flex align-items-center justify-content-center">
                                            <span class="material-symbols-outlined fs-5">local_shipping</span>
                                        </div>
                                        <h4 class="h6 fw-bold text-dark mb-0">Info Pengiriman</h4>
                                    </div>
                                    <div class="d-flex flex-column gap-3">
                                        <div class="border-bottom border-light-subtle pb-3">
                                            <p class="text-uppercase text-secondary fw-semibold mb-1"
                                                style="font-size: 0.7rem;">Ekspedisi</p>
                                            <p class="text-dark fw-medium small mb-0">JNE Trucking (JTR)</p>
                                        </div>
                                        <div
                                            class="border-bottom border-light-subtle pb-3 d-flex justify-content-between align-items-center">
                                            <div>
                                                <p class="text-uppercase text-secondary fw-semibold mb-1"
                                                    style="font-size: 0.7rem;">No. Resi</p>
                                                <p class="text-primary fw-bold font-monospace small mb-0">JNE-8829100293</p>
                                            </div>
                                            <button
                                                class="btn btn-sm btn-light border-0 text-secondary small py-0 px-2">Salin</button>
                                        </div>
                                        <div>
                                            <p class="text-uppercase text-secondary fw-semibold mb-1"
                                                style="font-size: 0.7rem;">Alamat</p>
                                            <p class="text-dark small lh-sm mb-0">Jl. Mangga Dua Raya No. 8, Ruko Grand ITC
                                                Permata Hijau Blok D5, Jakarta Pusat, 10730</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sidebar -->
            <div class="col-lg-4">
                <div class="d-flex flex-column gap-4">
                    <!-- Actions -->
                    <div class="card border border-light-subtle shadow-sm rounded-xl">
                        <div class="card-body p-4">
                            <h5 class="text-uppercase text-secondary fw-bold mb-3" style="font-size: 0.75rem;">Aksi</h5>
                            <div class="d-flex flex-column gap-3">
                                <button
                                    class="btn btn-primary fw-bold py-2 d-flex align-items-center justify-content-center gap-2 shadow-sm">
                                    <span class="material-symbols-outlined fs-5">download</span> Download Invoice PDF
                                </button>
                                <button
                                    class="btn btn-outline-secondary fw-medium py-2 d-flex align-items-center justify-content-center gap-2 bg-white">
                                    <span class="material-symbols-outlined fs-5">support_agent</span> Hubungi Admin
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Summary -->
                    <div class="card border border-light-subtle shadow-sm rounded-xl">
                        <div class="card-body p-4">
                            <h5 class="text-uppercase text-secondary fw-bold mb-3" style="font-size: 0.75rem;">Rincian
                                Pembayaran</h5>
                            <div class="d-flex flex-column gap-2 border-bottom border-dashed pb-3 mb-3">
                                <div class="d-flex justify-content-between small">
                                    <span class="text-secondary">Subtotal ({{ $order->items->count() }} item)</span>
                                    <span class="fw-medium text-dark">Rp {{ number_format($order->subtotal) }}</span>
                                </div>
                                <div class="d-flex justify-content-between small">
                                    <span class="text-secondary">Biaya Layanan</span>
                                    <span class="fw-medium text-dark">Rp {{ number_format($order->shipping_cost) }}</span>
                                </div>
                                <div class="d-flex justify-content-between small">
                                    <span class="text-secondary">Ongkos Kirim {{ $order->shipping_method }}</span>
                                    <span class="fw-medium text-dark">Rp {{ number_format($order->shipping_cost) }}</span>
                                </div>
                                <div class="d-flex justify-content-between small">
                                    <span class="text-secondary">Asuransi Pengiriman</span>
                                    <span class="fw-medium text-dark">Rp {{ number_format($order->insurance_cost) }}</span>
                                </div>
                                <div class="d-flex justify-content-between small text-success">
                                    <span>Diskon Voucher</span>
                                    <span class="fw-medium">- Rp 50.000</span>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                                <span class="fw-bold text-dark">Total Bayar</span>
                                <span class="h4 fw-bold text-primary mb-0">Rp
                                    {{ number_format($order->grand_total) }}</span>
                            </div>
                            <p class="text-end text-secondary small mt-1 mb-0" style="font-size: 0.75rem;">Sudah termasuk
                                PPN 11%</p>
                        </div>
                    </div>

                    <!-- Tracking History -->
                    <div class="card border border-light-subtle shadow-sm rounded-xl">
                        <div class="card-body p-4">
                            <h5 class="text-uppercase text-secondary fw-bold mb-3" style="font-size: 0.75rem;">Riwayat
                                Tracking</h5>
                            <div class="position-relative">
                                <!-- Item 1 -->
                                <div class="d-flex gap-3 position-relative">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="rounded-circle bg-primary mt-2 flex-shrink-0"
                                            style="width: 8px; height: 8px;"></div>
                                        <div class="bg-light-subtle h-100 mt-1" style="width: 2px; min-height: 40px;"></div>
                                    </div>
                                    <div class="pb-4">
                                        <p class="fw-semibold text-dark small mb-1">Paket keluar dari gudang Cakung</p>
                                        <p class="text-secondary small mb-0" style="font-size: 0.75rem;">21 Okt 2023, 09:00
                                            WIB</p>
                                    </div>
                                </div>

                                <!-- Item 2 -->
                                <div class="d-flex gap-3 position-relative">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="rounded-circle bg-secondary-subtle mt-2 flex-shrink-0"
                                            style="width: 8px; height: 8px;"></div>
                                        <div class="bg-light-subtle h-100 mt-1" style="width: 2px; min-height: 40px;"></div>
                                    </div>
                                    <div class="pb-4">
                                        <p class="fw-medium text-secondary small mb-1">Pembayaran diverifikasi</p>
                                        <p class="text-secondary small mb-0" style="font-size: 0.75rem;">20 Okt 2023, 15:45
                                            WIB</p>
                                    </div>
                                </div>

                                <!-- Item 3 -->
                                <div class="d-flex gap-3 position-relative">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="rounded-circle bg-secondary-subtle mt-2 flex-shrink-0"
                                            style="width: 8px; height: 8px;"></div>
                                    </div>
                                    <div>
                                        <p class="fw-medium text-secondary small mb-1">Pesanan dibuat</p>
                                        <p class="text-secondary small mb-0" style="font-size: 0.75rem;">20 Okt 2023, 14:30
                                            WIB</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .ring-4 {
            box-shadow: 0 0 0 4px var(--bs-primary-bg-subtle);
        }
    </style>
@endsection