@extends('layouts.app')

@section('content')
    <div class="container-xl py-4" style="max-width: 1440px;">
        <!-- Stepper -->
        <div class="d-flex flex-wrap align-items-center gap-2 mb-5">
            <div class="d-flex align-items-center gap-2">
                <span
                    class="d-flex align-items-center justify-content-center rounded-circle bg-primary text-white fw-bold fs-7"
                    style="width: 24px; height: 24px;">1</span>
                <span class="text-primary fw-semibold">Data Pembeli</span>
            </div>
            <span class="material-symbols-outlined fs-6 text-secondary">chevron_right</span>
            <div class="d-flex align-items-center gap-2">
                <span
                    class="d-flex align-items-center justify-content-center rounded-circle bg-primary text-white fw-bold fs-7"
                    style="width: 24px; height: 24px;">2</span>
                <span class="text-primary fw-semibold">Pengiriman</span>
            </div>
            <span class="material-symbols-outlined fs-6 text-secondary">chevron_right</span>
            <div class="d-flex align-items-center gap-2">
                <span
                    class="d-flex align-items-center justify-content-center rounded-circle border border-secondary text-secondary fw-bold fs-7"
                    style="width: 24px; height: 24px;">3</span>
                <span class="text-secondary fw-medium">Pembayaran</span>
            </div>
        </div>

        <div class="row g-5">
            <!-- Left Column: Forms -->
            <div class="col-lg-8">
                <div class="mb-4">
                    <h1 class="h2 fw-bold text-dark mb-2">Checkout</h1>
                    <p class="text-secondary">Lengkapi detail pengiriman untuk pesanan grosir Anda.</p>
                </div>

                <!-- Buyer Details -->
                <div class="card border border-light-subtle shadow-sm rounded-xl mb-4">
                    <div class="card-header bg-white border-bottom p-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-primary">person</span>
                            <h2 class="h5 fw-bold text-dark mb-0">Informasi Pembeli</h2>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium small text-dark">Nama Lengkap</label>
                                <input type="text" class="form-control" placeholder="Masukkan nama lengkap"
                                    value="Budi Santoso">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small text-dark">Nama Perusahaan (Opsional)</label>
                                <input type="text" class="form-control" placeholder="PT. Sukses Selalu">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small text-dark">Email</label>
                                <input type="email" class="form-control" placeholder="email@perusahaan.com"
                                    value="budi@example.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small text-dark">Nomor Telepon</label>
                                <input type="tel" class="form-control" placeholder="08xx-xxxx-xxxx" value="0812-3456-7890">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="card border border-light-subtle shadow-sm rounded-xl mb-4">
                    <div class="card-header bg-white border-bottom p-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-primary">local_shipping</span>
                            <h2 class="h5 fw-bold text-dark mb-0">Alamat Pengiriman</h2>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-medium small text-dark">Alamat Lengkap</label>
                            <textarea class="form-control" rows="3"
                                placeholder="Nama jalan, gedung, nomor rumah..."></textarea>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-medium small text-dark">Provinsi</label>
                                <select class="form-select">
                                    <option>DKI Jakarta</option>
                                    <option>Jawa Barat</option>
                                    <option>Jawa Timur</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium small text-dark">Kota/Kabupaten</label>
                                <select class="form-select">
                                    <option>Jakarta Selatan</option>
                                    <option>Jakarta Pusat</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium small text-dark">Kode Pos</label>
                                <input type="text" class="form-control" placeholder="12xxx">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Courier Selection -->
                <div class="card border border-light-subtle shadow-sm rounded-xl">
                    <div class="card-header bg-white border-bottom p-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-primary">local_shipping</span>
                            <h2 class="h5 fw-bold text-dark mb-0">Pilih Kurir</h2>
                        </div>
                    </div>
                    <div class="card-body p-4 d-flex flex-column gap-3">
                        <!-- Option 1 -->
                        <label
                            class="card bg-primary-subtle border-primary cursor-pointer transition-all hover-bg-primary-subtle p-3 position-relative">
                            <div class="d-flex align-items-start gap-3">
                                <div class="pt-1">
                                    <input class="form-check-input courier" type="radio" name="courier_select" value="jne">
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex flex-column flex-sm-row justify-content-between gap-1">
                                        <div>
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <span class="fw-bold text-dark">JNE Trucking (Cargo)</span>
                                                <span
                                                    class="badge bg-success-subtle text-success border border-success-subtle fw-medium">Rekomendasi
                                                    Grosir</span>
                                            </div>
                                            <p class="small text-secondary mb-0 mt-1">Estimasi 3-5 hari kerja. Cocok untuk
                                                paket berat > 5kg.</p>
                                        </div>
                                        <div class="text-sm-end">
                                            <span class="fw-bold text-dark fs-5">Rp 20.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- Option 2 -->
                        <label
                            class="card bg-white border border-light-subtle cursor-pointer transition-all hover-border-primary p-3 position-relative">
                            <div class="d-flex align-items-start gap-3">
                                <div class="pt-1">
                                    <input class="form-check-input courier" type="radio" name="courier_select" value="jnt">
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex flex-column flex-sm-row justify-content-between gap-1">
                                        <div>
                                            <span class="fw-bold text-dark">J&T Express - Reguler</span>
                                            <p class="small text-secondary mb-0 mt-1">Estimasi 2-3 hari kerja.</p>
                                        </div>
                                        <div class="text-sm-end">
                                            <span class="fw-bold text-dark fs-5">Rp 30.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- Option 3 -->
                        <label
                            class="card bg-white border border-light-subtle cursor-pointer transition-all hover-border-primary p-3 position-relative">
                            <div class="d-flex align-items-start gap-3">
                                <div class="pt-1">
                                    <input class="form-check-input border-secondary" type="radio" name="courier">
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex flex-column flex-sm-row justify-content-between gap-1">
                                        <div>
                                            <span class="fw-bold text-dark">GoSend Instant</span>
                                            <p class="small text-secondary mb-0 mt-1">Estimasi tiba hari ini (Max 3 jam).
                                            </p>
                                        </div>
                                        <div class="text-sm-end">
                                            <span class="fw-bold text-dark fs-5">Rp 120.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Right Column: Summary -->
            <div class="col-lg-4">
                <div class="sticky-top" style="top: 100px;">
                    <div class="card border border-light-subtle shadow-lg rounded-xl overflow-hidden">
                        <div class="card-header bg-body-tertiary border-bottom p-4">
                            <h3 class="h5 fw-bold text-dark mb-0">Ringkasan Pesanan</h3>
                        </div>
                        <div class="card-body p-4 d-flex flex-column gap-4">
                            <!-- Product Item -->
                            @foreach ($cartItems as $item)
                                <div class="d-flex gap-3">
                                    <div class="bg-body-tertiary border rounded p-1 flex-shrink-0"
                                        style="width: 64px; height: 64px;">
                                        <img src="{{ $item->product->thumbnail->file_path }}"
                                            class="w-100 h-100 object-fit-cover rounded" alt="Product">
                                    </div>
                                    <div class="flex-grow-1 d-flex flex-column justify-content-between">
                                        <div>
                                            <p class="fw-bold text-dark small lh-sm mb-1 line-clamp-2">
                                                {{ $item->product->name }}
                                            </p>
                                            <p class="small text-secondary mb-0">{{ $item->product->operator }}</p>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mt-1">
                                            <span class="badge bg-body-tertiary text-secondary border fw-medium">x
                                                {{$item->quantity}} Pcs</span>
                                            <span class="fw-bold text-dark small">Rp
                                                {{ number_format($item->quantity * $item->product->base_price) }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            <hr class="my-0 text-secondary opacity-25">

                            <!-- Breakdown -->
                            <form action="{{ route('checkout.confirm') }}" method="POST">
                                @csrf

                                <div class="d-flex flex-column gap-2">
                                    <div class="d-flex justify-content-between small">
                                        <span class="text-secondary">Subtotal</span>
                                        <span class="fw-medium text-dark">
                                            Rp {{ number_format($subtotal) }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between small">
                                        <span class="text-secondary">Ongkos Kirim</span>
                                        <span id="shipping_display" class="fw-medium text-dark">-</span>
                                    </div>
                                </div>

                                <hr class="my-0 text-secondary opacity-25">

                                <div class="d-flex justify-content-between align-items-end">
                                    <span class="fw-bold text-dark">Total Bayar</span>
                                    <span id="grand_total" data-subtotal="{{ $subtotal }}">
                                        Rp {{ number_format($subtotal) }}
                                    </span>
                                </div>

                                <button type="submit"
                                    class="btn btn-primary w-100 py-3 fw-bold d-flex align-items-center justify-content-center gap-2 shadow">
                                    <span>Lanjut ke Pembayaran</span>
                                    <span class="material-symbols-outlined fs-6">arrow_forward</span>
                                </button>

                                <!-- hidden -->
                                <input type="hidden" name="courier" id="courier">
                                <input type="hidden" name="service" id="service">
                                <input type="hidden" name="etd" id="etd">
                                <input type="hidden" name="shipping_cost" id="shipping_cost">
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .cursor-pointer {
            cursor: pointer;
        }

        .hover-border-primary:hover {
            border-color: var(--bs-primary) !important;
        }

        .hover-bg-primary-subtle:hover {
            background-color: var(--bs-primary-bg-subtle) !important;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
    <script>
        document.querySelectorAll('.courier').forEach(radio => {
            radio.addEventListener('change', function () {

                fetch('{{ route('checkout.shipping') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        courier: this.value
                    })
                })
                    .then(res => res.json())
                    .then(data => {

                        // tampilkan ongkir
                        document.getElementById('shipping_display').innerText =
                            'Rp ' + data.cost.toLocaleString('id-ID');

                        // simpan ke hidden input
                        document.getElementById('courier').value = data.courier;
                        document.getElementById('service').value = data.service;
                        document.getElementById('etd').value = data.etd;
                        document.getElementById('shipping_cost').value = data.cost;

                        // hitung ulang total
                        let subtotal = Number(
                            document.getElementById('grand_total').dataset.subtotal
                        );

                        let total = subtotal + data.cost;

                        document.getElementById('grand_total').innerText =
                            'Rp ' + total.toLocaleString('id-ID');
                    });
            });
        });
    </script>

@endsection