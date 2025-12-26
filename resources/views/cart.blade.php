@extends('layouts.app')

@section('content')
    <div class="container-xl py-4">
        <!-- Breadcrumbs -->
        <nav class="d-flex align-items-center small text-secondary mb-4">
            <a href="{{ route('home') }}" class="text-decoration-none text-secondary hover-text-primary">Beranda</a>
            <span class="mx-2 text-secondary-emphasis">/</span>
            <span class="fw-medium text-dark">Keranjang Belanja</span>
        </nav>

        <h1 class="h3 fw-bold text-dark mb-4">Keranjang Belanja</h1>

        <div class="row g-4">
            <!-- Left Column: Cart Items -->
            <div class="col-lg-8">
                <div class="card border border-light-subtle shadow-sm rounded-3 overflow-hidden">
                    <!-- Toolbar -->
                    <div
                        class="card-header bg-white border-bottom border-light-subtle p-3 d-flex justify-content-between align-items-center">
                        <div class="form-check mb-0">
                            <input class="form-check-input custom-checkbox" type="checkbox" id="selectAll" checked>
                            <label class="form-check-label fw-semibold small text-dark mt-1" for="selectAll">
                                Pilih Semua ({{ $cartItems->count() }})
                            </label>
                        </div>
                        <button class="btn btn-link text-danger text-decoration-none fw-medium small p-0">Hapus
                            Pilihan</button>
                    </div>

                    @if($cartItems->count() > 0)
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="bg-body-secondary text-secondary small text-uppercase">
                                    <tr>
                                        <th class="px-4 py-3 border-0" style="width: 50px;"></th>
                                        <th class="px-4 py-3 border-0" style="min-width: 300px;">Produk</th>
                                        <th class="px-4 py-3 border-0" style="min-width: 120px;">Harga Satuan</th>
                                        <th class="px-4 py-3 border-0" style="min-width: 160px;">KuantitaKuantitasz</th>
                                        <th class="px-4 py-3 border-0" style="min-width: 140px;">Total Harga</th>
                                        <th class="px-4 py-3 border-0 text-center" style="width: 80px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="border-top-0">
                                    @foreach($cartItems as $item)
                                        <tr class="group hover-bg-body-secondary transition-colors border-bottom">
                                            <td class="px-4 py-3 align-top">
                                                <input class="form-check-input mt-3 custom-checkbox" type="checkbox" checked>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="d-flex gap-3">
                                                    <div class="rounded-3 bg-body-tertiary border border-light-subtle overflow-hidden flex-shrink-0"
                                                        style="width: 64px; height: 64px;">
                                                        @if($item->product->thumbnail)
                                                            <img src="{{ $item->product->thumbnail->file_path }}"
                                                                alt="{{ $item->product->name }}" class="w-100 h-100 object-fit-cover">
                                                        @else
                                                            <div
                                                                class="w-100 h-100 bg-secondary-subtle d-flex align-items-center justify-content-center text-secondary small">
                                                                No Img</div>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <div class="mb-1">
                                                            <span class="badge bg-primary-subtle text-primary rounded-pill fw-bold"
                                                                style="font-size: 10px;">{{ strtoupper($item->product->operator) }}</span>
                                                        </div>
                                                        <h6 class="fw-bold text-dark mb-1 fs-7">{{ $item->product->name }}</h6>
                                                        <p class="text-secondary small mb-0 fs-8">SKU: {{ $item->product->slug }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 align-top">
                                                <span class="fw-medium text-dark mt-1 d-block fs-7">Rp
                                                    {{ number_format($item->product->base_price, 0, ',', '.') }}</span>
                                            </td>
                                            <td class="px-4 py-3 align-top">
                                                <form action="{{ route('cart.update', $item->id) }}" method="POST"
                                                    class="d-flex flex-column gap-1 mt-1">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div class="input-group input-group-sm rounded-lg" style="width: 120px;">
                                                        <button type="button"
                                                            onclick="this.parentNode.querySelector('input').stepDown(); this.form.submit();"
                                                            class="btn btn-outline-secondary d-flex align-items-center justify-content-center px-2">
                                                            <span class="material-symbols-outlined fs-7">remove</span>
                                                        </button>
                                                        <input type="number" name="quantity"
                                                            class="form-control text-center border-secondary-subtle"
                                                            value="{{ $item->quantity }}"
                                                            min="{{ $item->product->min_order_default }}"
                                                            onchange="this.form.submit()">
                                                        <button type="button"
                                                            onclick="this.parentNode.querySelector('input').stepUp(); this.form.submit();"
                                                            class="btn btn-outline-secondary d-flex align-items-center justify-content-center px-2">
                                                            <span class="material-symbols-outlined fs-7">add</span>
                                                        </button>
                                                    </div>
                                                    <span class="d-block fs-8 text-secondary ps-1">Min. order:
                                                        {{ $item->product->min_order_default }}</span>
                                                </form>
                                            </td>
                                            <td class="px-4 py-3 align-top">
                                                <span class="fw-bold text-primary mt-1 d-block fs-7">Rp
                                                    {{ number_format($item->quantity * $item->product->base_price, 0, ',', '.') }}</span>
                                            </td>
                                            <td class="px-4 py-3 align-top text-center">
                                                <form action="{{ route('cart.destroy', $item->id) }}" method="POST"
                                                    onsubmit="return confirm('Hapus produk ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-link text-secondary p-1 hover-text-danger rounded-circle bg-hover-danger-subtle mt-1">
                                                        <span class="material-symbols-outlined fs-5">delete</span>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-5 text-center">
                            <span class="material-symbols-outlined text-secondary mb-3"
                                style="font-size: 64px;">shopping_cart</span>
                            <h5 class="fw-bold text-dark mb-2">Keranjang Kosong</h5>
                            <p class="text-secondary mb-4">Belum ada produk di keranjang. Yuk, mulai belanja!</p>
                            <a href="{{ route('catalog') }}" class="btn btn-primary">Lihat Katalog</a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column: Summary -->
            <div class="col-lg-4">
                <div class="card border border-light-subtle shadow-sm rounded-3 p-4 sticky-top" style="top: 100px;">
                    <h5 class="fw-bold text-dark mb-4">Ringkasan Belanja</h5>

                    <div class="d-flex flex-column gap-3 pb-4 border-bottom border-light-subtle mb-4">
                        <div class="d-flex justify-content-between small">
                            <span class="text-secondary">Total Harga ({{ $totalItems }} Barang)</span>
                            <span class="fw-semibold text-dark">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <div class="pt-2">
                            <label class="form-label fs-8 fw-medium text-dark mb-1">Kode Promo</label>
                            <div class="d-flex gap-2">
                                <input type="text" class="form-control form-control-sm bg-body-tertiary"
                                    placeholder="Masukkan kode">
                                <button
                                    class="btn btn-sm btn-primary bg-primary-subtle text-primary border-primary-subtle fw-bold">Gunakan</button>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-4">
                        <div class="d-flex justify-content-between align-items-end">
                            <span class="fw-bold text-dark">Total Belanja</span>
                            <span class="h4 fw-bold text-primary mb-0 lh-1">Rp
                                {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        @if($cartItems->count() > 0)
                            <a href="{{ route('checkout') }}"
                                class="btn btn-primary w-100 py-2 fw-bold d-flex align-items-center justify-content-center gap-2 shadow-sm text-decoration-none">
                                <span>Lanjut ke Pembayaran</span>
                                <span class="material-symbols-outlined fs-5">arrow_forward</span>
                            </a>
                        @else
                            <button class="btn btn-primary w-100 py-2 fw-bold" disabled>Lanjut ke Pembayaran</button>
                        @endif

                        <p class="text-center small text-secondary mb-0" style="font-size: 0.75rem;">
                            Dengan melanjutkan, Anda menyetujui <a href="#" class="text-primary text-decoration-none">Syarat
                                & Ketentuan</a> Grosir Perdana.
                        </p>
                    </div>

                    <!-- Trust Badges -->
                    <div class="row g-2 mt-4">
                        <div class="col-6">
                            <div
                                class="d-flex align-items-center gap-2 p-2 border border-light-subtle rounded bg-body-tertiary">
                                <span class="material-symbols-outlined text-primary fs-4">verified_user</span>
                                <span class="fw-medium text-secondary" style="font-size: 10px; line-height: 1.2;">Pembayaran
                                    Aman</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div
                                class="d-flex align-items-center gap-2 p-2 border border-light-subtle rounded bg-body-tertiary">
                                <span class="material-symbols-outlined text-primary fs-4">local_shipping</span>
                                <span class="fw-medium text-secondary" style="font-size: 10px; line-height: 1.2;">Pengiriman
                                    Cepat</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .custom-checkbox {
            width: 1.2em;
            height: 1.2em;
            cursor: pointer;
        }

        .bg-hover-danger-subtle:hover {
            background-color: var(--bs-danger-bg-subtle);
            color: var(--bs-danger) !important;
        }

        .hover-bg-body-secondary:hover {
            background-color: var(--bs-secondary-bg-subtle) !important;
        }
    </style>
@endsection