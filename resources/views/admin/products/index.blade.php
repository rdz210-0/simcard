@extends('layouts.admin')

@section('page-title', 'Kelola Produk')

@section('content')
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kelola Produk</h4>
            <p class="text-secondary mb-0">Daftar semua stok kartu perdana tersedia.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <span class="material-symbols-outlined" style="font-size: 20px;">add</span>
            Tambah Produk
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-3 border p-3 mb-4">
        <form action="{{ route('admin.products.index') }}" method="GET" class="row g-3 align-items-end">
            <!-- Search -->
            <div class="col-md-4">
                <div class="position-relative">
                    <span class="material-symbols-outlined position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary" style="font-size: 20px;">search</span>
                    <input type="text" name="search" class="form-control ps-5" placeholder="Cari nama produk, SKU, atau operator..." value="{{ request('search') }}">
                </div>
            </div>
            
            <!-- Operator Filter -->
            <div class="col-md-2">
                <select name="operator" class="form-select">
                    <option value="">Operator: Semua</option>
                    @foreach($operators as $op)
                        <option value="{{ $op }}" {{ request('operator') == $op ? 'selected' : '' }}>{{ ucfirst($op) }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Status Filter -->
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Status: Semua</option>
                    <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="menipis" {{ request('status') == 'menipis' ? 'selected' : '' }}>Menipis</option>
                    <option value="habis" {{ request('status') == 'habis' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>
            
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2">
                    <span class="material-symbols-outlined" style="font-size: 18px;">filter_list</span>
                    Filter
                </button>
            </div>
            
            @if(request()->hasAny(['search', 'operator', 'status']))
                <div class="col-md-2">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-light w-100">Reset</a>
                </div>
            @endif
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-3 border overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 text-secondary small text-uppercase">SKU ID</th>
                        <th class="px-4 py-3 text-secondary small text-uppercase" style="min-width: 280px;">Produk</th>
                        <th class="px-4 py-3 text-secondary small text-uppercase">Operator</th>
                        <th class="px-4 py-3 text-secondary small text-uppercase">Harga B2B</th>
                        <th class="px-4 py-3 text-secondary small text-uppercase">Stok</th>
                        <th class="px-4 py-3 text-secondary small text-uppercase">Status</th>
                        <th class="px-4 py-3 text-secondary small text-uppercase text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td class="px-4 py-3">
                                <span class="text-primary fw-medium">#{{ strtoupper(substr($product->slug, 0, 8)) }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded overflow-hidden bg-light" style="width: 48px; height: 48px;">
                                        @if($product->thumbnail)
                                            <img src="{{ $product->thumbnail->file_path }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-secondary">
                                                <span class="material-symbols-outlined">image</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h6 class="fw-semibold mb-0 small">{{ $product->name }}</h6>
                                        <p class="text-secondary mb-0" style="font-size: 12px;">{{ Str::limit($product->description, 40) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $operatorColors = [
                                        'telkomsel' => 'danger',
                                        'indosat' => 'warning',
                                        'xl' => 'primary',
                                        'smartfren' => 'danger',
                                        'axis' => 'info',
                                        'tri' => 'success',
                                    ];
                                    $color = $operatorColors[strtolower($product->operator)] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $color }}-subtle text-{{ $color }} rounded-pill">{{ ucfirst($product->operator) }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="fw-medium">Rp {{ number_format($product->base_price, 0, ',', '.') }}</span>
                                <span class="text-secondary">/pcs</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="fw-medium">{{ number_format($product->stock) }} pcs</span>
                            </td>
                            <td class="px-4 py-3">
                                @if($product->stock > 50)
                                    <span class="badge bg-success-subtle text-success rounded-pill">Tersedia</span>
                                @elseif($product->stock > 0)
                                    <span class="badge bg-warning-subtle text-warning rounded-pill">Menipis</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill">Habis</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-end">
                                <div class="d-flex gap-1 justify-content-end">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-light btn-sm p-1" title="Edit">
                                        <span class="material-symbols-outlined" style="font-size: 18px;">edit</span>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light btn-sm p-1 text-danger" title="Hapus">
                                            <span class="material-symbols-outlined" style="font-size: 18px;">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <span class="material-symbols-outlined text-secondary mb-2" style="font-size: 48px;">inventory_2</span>
                                <p class="text-secondary mb-0">Tidak ada produk ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center p-3 border-top">
            <p class="text-secondary small mb-0">
                Menampilkan {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} produk
            </p>
            {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
