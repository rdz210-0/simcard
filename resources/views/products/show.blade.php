@extends('layouts.app')

@section('content')
    <div class="container-xl py-4">
        <!-- Breadcrumbs -->
        <nav class="d-flex align-items-center small text-secondary mb-4 overflow-x-auto text-nowrap pb-2 pb-md-0"
            style="font-size: 0.875rem;">
            <a href="{{ route('home') }}" class="text-decoration-none text-secondary hover-text-primary">Home</a>
            <span class="material-symbols-outlined fs-6 mx-2 text-secondary-emphasis">chevron_right</span>
            <a href="{{ route('catalog') }}" class="text-decoration-none text-secondary hover-text-primary">Katalog</a>
            <span class="material-symbols-outlined fs-6 mx-2 text-secondary-emphasis">chevron_right</span>
            <a href="{{ route('catalog', ['operators[]' => $product->operator]) }}"
                class="text-decoration-none text-secondary hover-text-primary">{{ $product->operator }}</a>
            <span class="material-symbols-outlined fs-6 mx-2 text-secondary-emphasis">chevron_right</span>
            <span class="fw-medium text-dark">{{ $product->name }}</span>
        </nav>

        <div class="row g-4 g-lg-5">
            <!-- Left Column: Product Gallery -->
            <div class="col-lg-5 d-flex flex-column gap-3">
                <div class="position-relative bg-white border rounded-xl overflow-hidden d-flex align-items-center justify-content-center p-2 group"
                    style="aspect-ratio: 1/1;">
                    @if($product->thumbnail)
                        <img src="{{ $product->thumbnail->file_path }}" alt="{{ $product->name }}" id="mainImage"
                            class="w-100 h-100 object-fit-contain rounded hover-scale transition-transform">
                    @else
                        <div
                            class="w-100 h-100 bg-secondary-subtle d-flex align-items-center justify-content-center text-secondary">
                            No Image</div>
                    @endif
                    <!-- <div class="position-absolute top-0 start-0 m-3 badge bg-warning text-dark fw-bold rounded-1 shadow-sm">
                                        BEST SELLER</div> -->
                </div>
                @if($product->media->count() > 1)
                    <div class="row g-2">
                        @foreach($product->media->take(4) as $media)
                            <div class="col-3">
                                <button onclick="changeMainImage(this, '{{ $media->file_path }}')"
                                    class="btn p-1 border rounded-lg w-100 h-100 bg-white hover-border-primary {{ $loop->first ? 'border-primary border-2' : '' }} thumb-btn">
                                    <img src="{{ $media->file_path }}" class="w-100 rounded object-fit-contain" alt="Thumb">
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right Column: Product Details & Order Widget -->
            <div class="col-lg-7">
                <div class="d-flex flex-column gap-4">

                    <!-- Header Section -->
                    <div class="border-bottom pb-4">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span
                                class="badge bg-primary-subtle text-primary rounded-pill fw-medium fs-8 px-3">{{ $product->operator }}</span>
                            @if($product->stock > 0)
                                <span class="badge bg-success-subtle text-success rounded-pill fw-medium fs-8 px-3">Stok
                                    Tersedia</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger rounded-pill fw-medium fs-8 px-3">Stok
                                    Habis</span>
                            @endif
                            <span class="badge bg-light text-secondary border rounded-pill fw-medium fs-8 px-3">Kondisi
                                Baru</span>
                        </div>
                        <h1 class="h2 fw-bold text-dark mb-2">{{ $product->name }}</h1>
                        <div class="d-flex align-items-center gap-3 text-secondary small">
                            <div class="d-flex align-items-center gap-1 text-warning">
                                <span class="material-symbols-outlined fs-6 fill-icon">star</span>
                                <span class="fw-bold text-dark">5.0</span>
                                <span class="text-secondary fw-normal">(0 Ulasan)</span>
                            </div>
                            <span class="text-body-tertiary">•</span>
                            <span>Terjual 0+ pcs</span>
                            <span class="text-body-tertiary">•</span>
                            <span>Min Pembelian: {{ $product->min_order_default }} pcs</span>
                        </div>
                    </div>

                    <div class="row g-4">
                        <!-- Wholesale Pricing -->
                        <div class="col-md-6 d-flex flex-column gap-3">
                            <h3 class="h5 fw-bold d-flex align-items-center gap-2 mb-0">
                                <span class="material-symbols-outlined text-primary">price_change</span>
                                Harga Grosir
                            </h3>
                            <!-- Simplified Pricing Display for now -->
                            <div class="border rounded-lg overflow-hidden p-3 bg-light">
                                <span class="d-block text-secondary small mb-1">Harga Satuan</span>
                                <span class="d-block fs-3 fw-bold text-primary">Rp
                                    {{ number_format($product->base_price, 0, ',', '.') }}</span>
                            </div>

                            <div
                                class="d-flex gap-2 p-3 bg-warning-subtle text-warning-emphasis rounded-lg border border-warning-subtle fs-8">
                                <span class="material-symbols-outlined fs-6">info</span>
                                <p class="mb-0">Harga dapat berubah sewaktu-waktu.</p>
                            </div>
                        </div>

                        <!-- Order Widget -->
                        <div class="col-md-6">
                            <div class="card border border-light-subtle shadow-sm rounded-xl sticky-top sticky-offset-20">
                                <div class="card-body p-4 d-flex flex-column gap-3">
                                    <div
                                        class="d-flex justify-content-between align-items-center pb-3 border-bottom border-light-subtle">
                                        <span class="small fw-medium text-secondary">Min. Pembelian</span>
                                        <span class="fw-bold fs-7">{{ $product->min_order_default }} Pcs</span>
                                    </div>

                                    <div>
                                        <label class="small fw-medium mb-2 d-block">Atur Jumlah</label>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="input-group input-group-sm rounded-lg overflow-hidden border"
                                                style="max-width: 140px;">
                                                <button onclick="updateQty(-1)"
                                                    class="btn btn-light bg-white border-0 text-secondary d-flex align-items-center px-2">
                                                    <span class="material-symbols-outlined fs-6">remove</span>
                                                </button>
                                                <input type="number" id="qtyInput"
                                                    class="form-control border-0 text-center fw-bold bg-white"
                                                    value="{{ $product->min_order_default }}"
                                                    min="{{ $product->min_order_default }}">
                                                <button onclick="updateQty(1)"
                                                    class="btn btn-light bg-white border-0 text-secondary d-flex align-items-center px-2">
                                                    <span class="material-symbols-outlined fs-6">add</span>
                                                </button>
                                            </div>
                                            <span class="small text-secondary">Stok: {{ $product->stock }}</span>
                                        </div>

                                    </div>

                                    <div class="d-flex justify-content-between align-items-end mt-1">
                                        <span class="small text-secondary">Subtotal</span>
                                        <span class="fs-4 fw-bold text-dark" id="subtotalDisplay">Rp
                                            {{ number_format($product->base_price * $product->min_order_default, 0, ',', '.') }}</span>
                                    </div>

                                    <div class="d-flex flex-column gap-2 mt-2">
                                        <form action="{{ route('cart.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="quantity" id="cartQuantity"
                                                value="{{ $product->min_order_default }}">
                                            <button type="submit"
                                                class="btn btn-primary w-100 fw-bold py-2 d-flex align-items-center justify-content-center gap-2">
                                                <span class="material-symbols-outlined">shopping_cart_checkout</span>
                                                Tambah ke Keranjang
                                            </button>
                                        </form>
                                        <button
                                            class="btn btn-outline-success fw-bold py-2 d-flex align-items-center justify-content-center gap-2">
                                            <span class="material-symbols-outlined">chat</span>
                                            Chat / Nego via WhatsApp
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <div class="mt-4">
                        <ul class="nav nav-tabs border-bottom-0 mb-3 gap-4" id="productTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button
                                    class="nav-link active p-0 pb-2 border-0 bg-transparent text-primary fw-bold border-bottom border-2 border-primary rounded-0"
                                    id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc-tab-pane" type="button"
                                    role="tab">Deskripsi Produk</button>
                            </li>
                            {{-- <li class="nav-item" role="presentation">
                                <button
                                    class="nav-link p-0 pb-2 border-0 bg-transparent text-secondary fw-medium rounded-0 hover-text-dark"
                                    id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs-tab-pane" type="button"
                                    role="tab">Spesifikasi</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button
                                    class="nav-link p-0 pb-2 border-0 bg-transparent text-secondary fw-medium rounded-0 hover-text-dark"
                                    id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews-tab-pane" type="button"
                                    role="tab">Ulasan (124)</button>
                            </li> --}}
                        </ul>
                        <div class="tab-content text-secondary small lh-lg" id="productTabsContent">
                            <div class="tab-pane fade show active" id="desc-tab-pane" role="tabpanel" tabindex="0">
                                {!! nl2br(e($product->description)) !!}
                            </div>
                            {{-- <div class="tab-pane fade" id="specs-tab-pane" role="tabpanel" tabindex="0">...</div>
                            <div class="tab-pane fade" id="reviews-tab-pane" role="tabpanel" tabindex="0">...</div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <div class="mt-5 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h4 fw-bold text-dark mb-0">Produk Serupa</h2>
                <a href="#" class="text-primary fw-medium text-decoration-none d-flex align-items-center gap-1 fs-7">
                    Lihat Semua <span class="material-symbols-outlined fs-6">arrow_forward</span>
                </a>
            </div>

            <div class="row row-cols-2 row-cols-md-4 row-cols-lg-5 g-3">
                <!-- Product Card 1 -->
                <div class="col">
                    <div class="card h-100 border border-light-subtle rounded-3 overflow-hidden hover-card pointer-event"
                        role="button">
                        <div class="position-relative bg-body-secondary p-2 d-flex align-items-center justify-content-center"
                            style="aspect-ratio: 1/1;">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuAFo80IrTZdh0f9xVxE0D9ErZPcbWIRV1tyCLuBLO3wlPT4KsIClVYVMdWYRp-WzHs_DdMjFTPEZD7nd56AgZiqR2LOMsLXhHEfxNLWsk-x9Q4yG5uYFI73HzIeQTwzfSVDujlHEuve4urHQiky1GpLgQeRuM2knb325P-TF5xkm00nS5wzJcpJv79AHesli7CSBm9Aoweuwj7Ho79Y1Coc1dqmq3zbz6eMVsRE0rOJvLBzHkXlrZ8xrinNqr_qMMneaPWarMsHxiE"
                                class="w-100 h-100 object-fit-cover hover-scale" alt="Product">
                        </div>
                        <div class="p-3">
                            <div class="fs-8 text-secondary mb-1">Telkomsel</div>
                            <h3 class="fs-7 fw-bold text-dark text-truncate-2 mb-2" style="min-height: 2.5em;">Kartu Perdana
                                Simpati Loop 10GB 30 Hari</h3>
                            <div class="d-flex flex-column">
                                <span class="fs-8 text-body-tertiary text-decoration-line-through">Rp 35.000</span>
                                <span class="fs-6 fw-bold text-primary">Rp 32.500</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product Card 2 -->
                <div class="col">
                    <div class="card h-100 border border-light-subtle rounded-3 overflow-hidden hover-card pointer-event"
                        role="button">
                        <div class="position-relative bg-body-secondary p-2 d-flex align-items-center justify-content-center"
                            style="aspect-ratio: 1/1;">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuC_DftbrJtRrZs6EHv1NQMBUARGwXpeWu3k74W030lQDXJvvLvK1gBxzX99HHa6RHcpyFM8E46vwmhg4hFJ_vS67vSGxFIf4ZtWuKj0igDkIsU5mqQpTVySZ_mwiYd0n3-eRT-w3vNp7B3Ij5wU_uT6COJeDUGejUKGoIDBKxSqiFf4MK4Ayafa2gK6q9EnBZ5HQehL_1naGXonGbIE0pb-uG4ZLeQNr4-NyQGoXg1t17M2uiBVEK6tO3QC3V_wt980xKiAppTsZVQ"
                                class="w-100 h-100 object-fit-cover hover-scale" alt="Product">
                        </div>
                        <div class="p-3">
                            <div class="fs-8 text-secondary mb-1">Indosat</div>
                            <h3 class="fs-7 fw-bold text-dark text-truncate-2 mb-2" style="min-height: 2.5em;">Indosat
                                Freedom Internet 25GB Full</h3>
                            <div class="d-flex flex-column">
                                <span class="fs-8 text-body-tertiary text-decoration-line-through">Rp 55.000</span>
                                <span class="fs-6 fw-bold text-primary">Rp 51.000</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product Card 3 -->
                <div class="col">
                    <div class="card h-100 border border-light-subtle rounded-3 overflow-hidden hover-card pointer-event"
                        role="button">
                        <div class="position-relative bg-body-secondary p-2 d-flex align-items-center justify-content-center"
                            style="aspect-ratio: 1/1;">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuC50pxe4hjoaH3K7-Z41LTxYVPFmA4Ly8TFA-02rMTXRdaQ2H7PzK8_cXVi8yKJkCBtLUY9ySx1xDIQ5C6RU490FcK-rmlxmJ_RYKPj340gBbJrOTYu3JeR-QJJy-cYEKS-zHyVPwzjyP80dsd-1xj9PPwE9JVCUQ0VRDanXWaoRUgpudIsO7q3PnMpZvNBhONyl14n5S9RAiGfq95hPLPp8pIW3rJL_qpg9PxFDM5nxQfY86hNIdxjPCRAu5qmhA1MldGgdEOUMQ8"
                                class="w-100 h-100 object-fit-cover hover-scale" alt="Product">
                        </div>
                        <div class="p-3">
                            <div class="fs-8 text-secondary mb-1">XL Axiata</div>
                            <h3 class="fs-7 fw-bold text-dark text-truncate-2 mb-2" style="min-height: 2.5em;">XL Xtra Combo
                                Flex M 18GB</h3>
                            <div class="d-flex flex-column">
                                <span class="fs-8 text-body-tertiary text-decoration-line-through">Rp 48.000</span>
                                <span class="fs-6 fw-bold text-primary">Rp 45.000</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product Card 4 -->
                <div class="col">
                    <div class="card h-100 border border-light-subtle rounded-3 overflow-hidden hover-card pointer-event"
                        role="button">
                        <div class="position-relative bg-body-secondary p-2 d-flex align-items-center justify-content-center"
                            style="aspect-ratio: 1/1;">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuD4GYmx0BQ0z64QKlCrRQ-tRJwxYWtMqzrYem7WG983endbSO3HANsJsC3-1ku0a_Pp5E9O36tjh9-U2MSsmT7i2yofpJN9OjPw8EJMKE1-uxfXfiT1qIhhvKh_MW1-4a0vjBNIGtHnqX8Tc40gqGCbNbc-WnOULo7YH5BFF94KeOuqRKVN-V8gnARTc32Q7-nrTZPbGqWtss_WwJrqFUeghyaexOqST_wI5E_iZGWq8ClsErXM0TNMMHH1lOQZHZd1IpXOlb4th-M"
                                class="w-100 h-100 object-fit-cover hover-scale" alt="Product">
                        </div>
                        <div class="p-3">
                            <div class="fs-8 text-secondary mb-1">AXIS</div>
                            <h3 class="fs-7 fw-bold text-dark text-truncate-2 mb-2" style="min-height: 2.5em;">AXIS Bronet
                                24 Jam 16GB</h3>
                            <div class="d-flex flex-column">
                                <span class="fs-8 text-body-tertiary text-decoration-line-through">Rp 30.000</span>
                                <span class="fs-6 fw-bold text-primary">Rp 28.500</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product Card 5 -->
                <div class="col">
                    <div class="card h-100 border border-light-subtle rounded-3 overflow-hidden hover-card pointer-event"
                        role="button">
                        <div class="position-relative bg-body-secondary p-2 d-flex align-items-center justify-content-center"
                            style="aspect-ratio: 1/1;">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuA8M03NwhM-K8sWAtM_CoxuCGSkatumbrEfEguFTEOpI9v7SgdwG8jNNYzfip7J48w9PE1ER6B14DtgzzSEfD4spTd8j5Mijp1CecA--00CuEvvsQ-TdnWRWC8Baz57XNUuhPRzG8-4WIjhRKdSbtZuXfGkVmgidCeJFY69n9BlRRPVwDcSzAwHehW6DgT46VuAz1LyaMcSFRJhe_eNkv6EAK53biNrv2ti8RBP-iAw4Qf5Ww0NJsKgM7iIQnsREIuubknuWYSWvNs"
                                class="w-100 h-100 object-fit-cover hover-scale" alt="Product">
                        </div>
                        <div class="p-3">
                            <div class="fs-8 text-secondary mb-1">Smartfren</div>
                            <h3 class="fs-7 fw-bold text-dark text-truncate-2 mb-2" style="min-height: 2.5em;">Smartfren
                                Unlimited Nonstop 12GB</h3>
                            <div class="d-flex flex-column">
                                <span class="fs-8 text-body-tertiary text-decoration-line-through">Rp 40.000</span>
                                <span class="fs-6 fw-bold text-primary">Rp 37.000</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <script>
            const basePrice = {{ $product->base_price }};
            const minOrder = {{ $product->min_order_default }};

            function updateQty(change) {
                let input = document.getElementById('qtyInput');
                let currentVal = parseInt(input.value) || minOrder;
                let newVal = currentVal + change;
                if (newVal < minOrder) newVal = minOrder;

                input.value = newVal;
                updateSubtotal(newVal);
            }

            function updateSubtotal(qty) {
                let subtotal = qty * basePrice;
                document.getElementById('subtotalDisplay').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal);
            }

            document.getElementById('qtyInput').addEventListener('change', function () {
                let val = parseInt(this.value);
                if (val < minOrder) {
                    this.value = minOrder;
                    val = minOrder;
                }
                updateSubtotal(val);
            });

            function changeMainImage(btn, src) {
                document.getElementById('mainImage').src = src;
                document.querySelectorAll('.thumb-btn').forEach(el => el.classList.remove('border-primary', 'border-2'));
                btn.classList.add('border-primary', 'border-2');
            }
        </script>

        <style>
            .fill-icon {
                font-variation-settings: 'FILL' 1;
            }

            .sticky-offset-20 {
                top: 100px;
                z-index: 10;
            }

            /* Adjusted for sticky header */
            .hover-border-primary:hover {
                border-color: var(--bs-primary) !important;
            }

            .hover-text-primary:hover {
                color: var(--bs-primary) !important;
            }

            .hover-text-dark:hover {
                color: var(--bs-body-color) !important;
            }

            .hover-scale {
                transition: transform 0.3s ease;
            }

            .group:hover .hover-scale {
                transform: scale(1.05);
            }

            .pointer-event {
                cursor: pointer;
            }
        </style>
@endsection