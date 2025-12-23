@extends('layouts.admin')

@section('page-title', 'Kelola Pelanggan')

@section('content')
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kelola Pelanggan</h4>
            <p class="text-secondary mb-0">Daftar semua pelanggan terdaftar.</p>
        </div>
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
        <form action="{{ route('admin.customers.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-6">
                <div class="position-relative">
                    <span class="material-symbols-outlined position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary" style="font-size: 20px;">search</span>
                    <input type="text" name="search" class="form-control ps-5" placeholder="Cari nama, email, atau nomor telepon..." value="{{ request('search') }}">
                </div>
            </div>
            
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2">
                    <span class="material-symbols-outlined" style="font-size: 18px;">search</span>
                    Cari
                </button>
            </div>
            
            @if(request('search'))
                <div class="col-md-2">
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-light w-100">Reset</a>
                </div>
            @endif
        </form>
    </div>

    <!-- Customers Table -->
    <div class="bg-white rounded-3 border overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 text-secondary small text-uppercase">Pelanggan</th>
                        <th class="px-4 py-3 text-secondary small text-uppercase">Email</th>
                        <th class="px-4 py-3 text-secondary small text-uppercase">Telepon</th>
                        <th class="px-4 py-3 text-secondary small text-uppercase">Item Keranjang</th>
                        <th class="px-4 py-3 text-secondary small text-uppercase">Terdaftar</th>
                        <th class="px-4 py-3 text-secondary small text-uppercase text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" 
                                         style="width: 40px; height: 40px; background-color: #{{ substr(md5($customer->email), 0, 6) }};">
                                        {{ strtoupper(substr($customer->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <h6 class="fw-semibold mb-0 small">{{ $customer->name }}</h6>
                                        <p class="text-secondary mb-0" style="font-size: 12px;">ID: #{{ $customer->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-secondary">{{ $customer->email }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="fw-medium">{{ $customer->phone ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                @if($customer->cart_items_count > 0)
                                    <span class="badge bg-primary-subtle text-primary rounded-pill">{{ $customer->cart_items_count }} item</span>
                                @else
                                    <span class="text-secondary">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-secondary">{{ $customer->created_at->format('d M Y') }}</span>
                            </td>
                            <td class="px-4 py-3 text-end">
                                <div class="d-flex gap-1 justify-content-end">
                                    <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-light btn-sm p-1" title="Lihat Detail">
                                        <span class="material-symbols-outlined" style="font-size: 18px;">visibility</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <span class="material-symbols-outlined text-secondary mb-2" style="font-size: 48px;">group</span>
                                <p class="text-secondary mb-0">Tidak ada pelanggan ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center p-3 border-top">
            <p class="text-secondary small mb-0">
                Menampilkan {{ $customers->firstItem() ?? 0 }}-{{ $customers->lastItem() ?? 0 }} dari {{ $customers->total() }} pelanggan
            </p>
            {{ $customers->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
