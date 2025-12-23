@extends('layouts.app')

@section('content')
    <div class="container-xl py-4">

        <!-- Page Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold text-dark mb-1">Katalog Produk</h1>
                <p class="text-secondary small mb-0">Temukan kartu perdana dengan harga grosir terbaik.</p>
            </div>
            <!-- Search & Sort -->
            <div class="card border-light-subtle shadow-sm flex-fill flex-md-grow-0"
                style="min-width: 300px; max-width: 100%;">
                <div class="card-body p-2 p-md-3 d-flex flex-column flex-md-row gap-3">
                    <div class="position-relative flex-fill">
                        <form action="{{ route('catalog') }}" method="GET" class="w-100">
                             <!-- Hidden inputs to preserve other filters when searching -->
                            @foreach(request()->all() as $key => $value)
                                @if($key != 'search' && !is_array($value))
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endif
                                @if(is_array($value) && $key != 'search')
                                     @foreach($value as $v)
                                        <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                                    @endforeach
                                @endif
                            @endforeach

                            <span
                                class="material-symbols-outlined position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary"
                                style="font-size: 20px;">search</span>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm ps-5 bg-body-tertiary border-0"
                                placeholder="Cari produk, SKU, atau operator..." onkeydown="if(event.key === 'Enter') this.form.submit()">
                        </form>
                    </div>
                    <div class="d-flex align-items-center gap-2" style="min-width: 200px;">
                        <div class="position-relative w-100">
                            <span
                                class="material-symbols-outlined position-absolute top-50 start-0 translate-middle-y ms-2 text-secondary"
                                style="font-size: 20px;">sort</span>
                            <select class="form-select form-select-sm ps-5 bg-body-tertiary border-0 cursor-pointer"
                                onchange="let url = new URL(window.location.href); url.searchParams.set('sort', this.value); window.location.href = url.toString();">
                                <option value="relevance" {{ request('sort') == 'relevance' ? 'selected' : '' }}>Paling Relevan</option>
                                <option value="lowest_price" {{ request('sort') == 'lowest_price' ? 'selected' : '' }}>Harga Terendah</option>
                                <option value="highest_price" {{ request('sort') == 'highest_price' ? 'selected' : '' }}>Harga Tertinggi</option>
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Produk Terbaru</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Sidebar Filters -->
            <div class="col-lg-3">
                <form action="{{ route('catalog') }}" method="GET" id="filterForm">
                    <!-- Preserve Search and Sort if hidden logic needed, but usually we keep them in sync or just let form submit everything -->
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif

                <div class="d-flex flex-column gap-4">

                    <!-- Operator Filter -->
                    <div>
                        <h3 class="small fw-bold text-uppercase text-dark tracking-wide mb-3">Operator</h3>
                        <div class="d-flex flex-column gap-2">
                            @foreach(['Telkomsel' => 'Telkomsel', 'Indosat Ooredoo' => 'Indosat Ooredoo', 'XL Axiata' => 'XL Axiata', 'Tri (3)' => 'Tri (3)', 'Smartfren' => 'Smartfren'] as $label => $value)
                                <label class="d-flex align-items-center gap-2 cursor-pointer group">
                                    <input type="checkbox" name="operators[]" value="{{ $value }}" 
                                        class="form-check-input rounded border-secondary-subtle"
                                        style="width: 16px; height: 16px;" 
                                        {{ in_array($value, request('operators', [])) ? 'checked' : '' }}
                                        onchange="document.getElementById('filterForm').submit()">
                                    <span class="text-secondary group-hover-text-primary"
                                        style="font-size: 12px;">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <hr class="border-secondary-subtle my-0">

                    <!-- Price Filter -->
                    <div>
                        <h3 class="small fw-bold text-uppercase text-dark tracking-wide mb-3">Harga Grosir (per pcs)</h3>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fs-8 text-secondary mb-1">Min</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-body-tertiary border-0 text-secondary px-2">Rp</span>
                                    <input type="number" name="price_min" value="{{ request('price_min') }}" class="form-control bg-body-tertiary border-0" placeholder="0">
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label fs-8 text-secondary mb-1">Max</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-body-tertiary border-0 text-secondary px-2">Rp</span>
                                    <input type="number" name="price_max" value="{{ request('price_max') }}" class="form-control bg-body-tertiary border-0" placeholder="MAX">
                                </div>
                            </div>
                        </div>
                        <button type="submit"
                            class="btn btn-sm btn-light w-100 fw-bold fs-8 bg-body-secondary border-0 text-secondary">Terapkan</button>
                    </div>

                    <hr class="border-secondary-subtle my-0">

                    <!-- MOQ Filter -->
                    <div>
                        <h3 class="small fw-bold text-uppercase text-dark tracking-wide mb-3">Min. Pembelian</h3>
                        <div class="d-flex flex-column gap-2">
                            @foreach(['Semua' => '', '< 50 pcs' => '<50', '50 - 100 pcs' => '50-100', '> 100 pcs' => '>100'] as $label => $val)
                                <label class="d-flex align-items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="moq" value="{{ $val }}" class="form-check-input border-secondary-subtle"
                                        style="width: 16px; height: 16px;"
                                        {{ request('moq') == $val ? 'checked' : '' }}
                                        onchange="document.getElementById('filterForm').submit()">
                                    <span class="small text-secondary group-hover-text-primary">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                </div>
                </form>
            </div>

            <!-- Product Grid -->
            <div class="col-lg-9">

                <!-- Active Filters -->
                @if(request()->hasAny(['operators', 'price_min', 'price_max', 'moq', 'search']))
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <!-- Search Filter -->
                    @if(request('search'))
                        <div class="d-inline-flex align-items-center gap-1 px-3 py-1 rounded-pill bg-primary-subtle text-primary border border-primary-subtle fs-8 fw-medium">
                            Search: {{ request('search') }}
                            <a href="{{ route('catalog', request()->except('search')) }}" class="btn btn-link p-0 text-primary d-flex align-items-center text-decoration-none">
                                <span class="material-symbols-outlined small">close</span>
                            </a>
                        </div>
                    @endif

                    <!-- Operator Filters -->
                    @if(request('operators'))
                        @foreach(request('operators') as $operator)
                            <div class="d-inline-flex align-items-center gap-1 px-3 py-1 rounded-pill bg-primary-subtle text-primary border border-primary-subtle fs-8 fw-medium">
                                {{ $operator }}
                                <a href="{{ route('catalog', array_merge(request()->except('operators'), ['operators' => array_diff(request('operators'), [$operator])])) }}" 
                                   class="btn btn-link p-0 text-primary d-flex align-items-center text-decoration-none">
                                    <span class="material-symbols-outlined small">close</span>
                                </a>
                            </div>
                        @endforeach
                    @endif

                    <!-- Price Filters -->
                    @if(request('price_min') || request('price_max'))
                        <div class="d-inline-flex align-items-center gap-1 px-3 py-1 rounded-pill bg-primary-subtle text-primary border border-primary-subtle fs-8 fw-medium">
                            @if(request('price_min') && request('price_max'))
                                Rp {{ number_format(request('price_min'),0,',','.') }} - Rp {{ number_format(request('price_max'),0,',','.') }}
                            @elseif(request('price_min'))
                                Min: Rp {{ number_format(request('price_min'),0,',','.') }}
                            @else
                                Max: Rp {{ number_format(request('price_max'),0,',','.') }}
                            @endif
                            <a href="{{ route('catalog', request()->except(['price_min', 'price_max'])) }}" class="btn btn-link p-0 text-primary d-flex align-items-center text-decoration-none">
                                <span class="material-symbols-outlined small">close</span>
                            </a>
                        </div>
                    @endif

                    <!-- MOQ Filter -->
                    @if(request('moq'))
                        <div class="d-inline-flex align-items-center gap-1 px-3 py-1 rounded-pill bg-primary-subtle text-primary border border-primary-subtle fs-8 fw-medium">
                            MOQ: {{ request('moq') }}
                            <a href="{{ route('catalog', request()->except('moq')) }}" class="btn btn-link p-0 text-primary d-flex align-items-center text-decoration-none">
                                <span class="material-symbols-outlined small">close</span>
                            </a>
                        </div>
                    @endif

                    <a href="{{ route('catalog') }}" class="btn btn-link text-secondary text-decoration-underline fs-8 ms-2">Reset Filter</a>
                </div>
                @endif

                <!-- Grid -->
                <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-xl-3 row-cols-xxl-4">



                    @foreach ($products as $product)
                        <div class="col">
                            <div class="card h-100 border border-light-subtle rounded-lg overflow-hidden hover-card group">
                                <a href="{{ route('products.show', $product['slug']) }}" class="text-decoration-none">
                                    <div class="position-relative p-0 overflow-hidden d-flex align-items-center justify-content-center {{ !$product['image'] ? $product['bg'] : 'bg-light' }}"
                                        style="height: 160px;">
                                        
                                        @if($product['image'])
                                            <img src="{{ $product['image'] }}" alt="{{ $product['brand'] }}" class="w-100 h-100 object-fit-cover">
                                        @else
                                            <!-- Gradient Overlay for fallback -->
                                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-white opacity-10"
                                                style="background: linear-gradient(to top right, rgba(255,255,255,0.1), rgba(255,255,255,0));">
                                            </div>

                                            <h3 class="position-relative text-white fw-bold fs-5 tracking-wider mb-0"
                                                style="@if($product['brand'] == 'Indosat') color: #0f172a !important; @endif">
                                                {{ $product['brand'] }}
                                            </h3>
                                        @endif

                                        @if($product['tag'])
                                            <span
                                                class="position-absolute top-0 end-0 m-2 badge {{ $product['tag']['class'] }} fw-bold text-uppercase fs-8 rounded shadow-sm">
                                                {{ $product['tag']['text'] }}
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Card Body -->
                                    <div class="card-body d-flex flex-column p-3">
                                        <div class="mb-2">
                                            <span
                                                class="d-block fs-8 fw-medium text-secondary mb-1">{{ $product['category'] }}</span>
                                            <h3 class="fs-5 fw-bold text-dark lh-sm text-truncate-2" style="min-height: 2.5em;">
                                                {{ $product['name'] }}
                                            </h3>
                                        </div>

                                        <div class="mt-auto pt-2 border-top border-light-subtle">
                                            <div class="mb-3">
                                                <p class=" fw-bold text-primary mb-0" style="font-size: 18px;">
                                                    {{ $product['price'] }}
                                                </p>
                                                <p class="text-body-tertiary text-decoration-line-through mb-0"
                                                    style="font-size: 12px;">
                                                    {{ $product['old_price'] }}
                                                </p>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center text-secondary mb-3"
                                                style="font-size: 12px;">
                                                <span class="d-flex align-items-center gap-1">
                                                    <span class="material-symbols-outlined fs-5">inventory_2</span> Stok:
                                                    {{ $product['stock'] }}
                                                </span>
                                                <span class="d-flex align-items-center gap-1">
                                                    <span class="material-symbols-outlined fs-5">shopping_bag</span> Min:
                                                    {{ $product['min_order'] }}
                                                </span>
                                            </div>

                                            <button
                                                class="btn btn-primary w-100 btn-sm fw-bold d-flex align-items-center justify-content-center gap-2 py-2">
                                                <span class="material-symbols-outlined fs-6">add_shopping_cart</span> Tambah
                                            </button>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach

                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-5 gap-2">
                    <button class="btn btn-light bg-white border border-light-subtle text-secondary disabled shadow-sm"
                        style="width: 40px; height: 40px;">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </button>
                    <button class="btn btn-primary fw-bold shadow-sm" style="width: 40px; height: 40px;">1</button>
                    <button
                        class="btn btn-light bg-white border border-light-subtle text-dark fw-medium shadow-sm hover-primary"
                        style="width: 40px; height: 40px;">2</button>
                    <button
                        class="btn btn-light bg-white border border-light-subtle text-dark fw-medium shadow-sm hover-primary"
                        style="width: 40px; height: 40px;">3</button>
                    <span class="d-flex align-items-center justify-content-center text-secondary px-2">...</span>
                    <button
                        class="btn btn-light bg-white border border-light-subtle text-dark fw-medium shadow-sm hover-primary"
                        style="width: 40px; height: 40px;">8</button>
                    <button
                        class="btn btn-light bg-white border border-light-subtle text-dark fw-medium shadow-sm hover-primary"
                        style="width: 40px; height: 40px;">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </button>
                </div>

            </div>
        </div>
    </div>
@endsection