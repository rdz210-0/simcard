@extends('layouts.admin')

@section('page-title', 'Kelola Pesanan')

@section('content')
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    "primary": "#607afb",
                    "background-light": "#f5f6f8",
                    "background-dark": "#0f1323",
                    "surface-dark": "#1e2338",
                },
                fontFamily: {
                    "display": ["Inter", "sans-serif"]
                },
                borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
            },
        },
    }
</script>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<div class="max-w-7xl mx-auto px-6 py-8 flex flex-col gap-6 font-display antialiased text-slate-900 dark:text-white">
    <!-- Breadcrumbs & Heading -->
    <div class="flex flex-col gap-1">
        <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 mb-2">
            <a class="hover:text-primary transition-colors" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="font-medium text-slate-900 dark:text-white">Pesanan</span>
        </div>
        <div class="flex justify-between items-end flex-wrap gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Kelola Pesanan</h1>
                <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Pantau transaksi dan perbarui status pengiriman pelanggan grosir.</p>
            </div>
        </div>
    </div>

    <!-- Filters & Toolbar -->
    <div class="flex flex-col sm:flex-row justify-between items-center bg-white dark:bg-surface-dark rounded-xl p-1 shadow-sm border border-slate-200 dark:border-slate-700">
        <!-- Tabs -->
        <div class="flex w-full sm:w-auto overflow-x-auto no-scrollbar">
            <a class="px-5 py-2.5 text-sm font-semibold {{ !$status || $status == 'all' ? 'text-primary border-b-2 border-primary bg-primary/5 dark:bg-primary/10' : 'text-slate-500' }} whitespace-nowrap" href="{{ route('admin.orders.index', ['status' => 'all']) }}">
                Semua
            </a>
            <a class="px-5 py-2.5 text-sm font-medium {{ $status == 'pending' ? 'text-primary border-b-2 border-primary bg-primary/5 dark:bg-primary/10' : 'text-slate-500' }} hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 whitespace-nowrap" href="{{ route('admin.orders.index', ['status' => 'pending']) }}">
                Pending
            </a>
            <a class="px-5 py-2.5 text-sm font-medium {{ $status == 'paid' ? 'text-primary border-b-2 border-primary bg-primary/5 dark:bg-primary/10' : 'text-slate-500' }} hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 whitespace-nowrap" href="{{ route('admin.orders.index', ['status' => 'paid']) }}">
                Lunas
            </a>
        </div>
        <!-- Search -->
        <div class="w-full sm:w-auto p-2">
            <form action="{{ route('admin.orders.index') }}" method="GET">
                <div class="relative group">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-primary text-[20px]">search</span>
                    <input name="search" class="w-full sm:w-72 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-lg pl-10 pr-4 py-2 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-slate-900 dark:text-white placeholder:text-slate-400" placeholder="Cari No. Invoice atau Pembeli..." type="text" value="{{ request('search') }}"/>
                </div>
            </form>
        </div>
    </div>

    <!-- Order List Table -->
    <div class="bg-white dark:bg-surface-dark rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
                        <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200 whitespace-nowrap">No. Invoice</th>
                        <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200 whitespace-nowrap">Pembeli</th>
                        <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200 whitespace-nowrap">Tanggal</th>
                        <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200 whitespace-nowrap">Total</th>
                        <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200 whitespace-nowrap">Status</th>
                        <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($orders as $order)
                        <tr class="group hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors cursor-pointer {{ $selectedOrder && $selectedOrder->id == $order->id ? 'bg-blue-50/50 dark:bg-blue-900/10 border-l-4 border-l-primary' : 'border-l-4 border-l-transparent' }}" 
                            onclick="window.location.href='{{ route('admin.orders.index', ['order_id' => $order->id, 'status' => $status, 'search' => request('search')]) }}'">
                            <td class="px-6 py-4 font-medium {{ $selectedOrder && $selectedOrder->id == $order->id ? 'text-primary' : 'text-slate-700 dark:text-slate-300' }}">{{ $order->order_number }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-medium text-slate-900 dark:text-white">{{ $order->user->name }}</span>
                                    <span class="text-xs text-slate-500">{{ $order->user->addresses->first()->city ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-400">{{ $order->created_at->translatedFormat('d M Y') }}</td>
                            <td class="px-6 py-4 font-medium text-slate-900 dark:text-white tabular-nums">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/10 dark:text-yellow-400',
                                        'paid' => 'bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-400',
                                        'cancelled' => 'bg-red-100 text-red-700 dark:bg-red-500/10 dark:text-red-400',
                                    ];
                                    $statusLabels = [
                                        'pending' => 'Pending',
                                        'paid' => 'Lunas',
                                        'cancelled' => 'Dibatalkan',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusColors[$order->status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button class="p-1 rounded-full hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-400 dark:text-slate-500 hover:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-[20px]">{{ $selectedOrder && $selectedOrder->id == $order->id ? 'visibility' : 'chevron_right' }}</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500 dark:text-slate-400">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between">
            <span class="text-sm text-slate-500 dark:text-slate-400">
                Menampilkan {{ $orders->firstItem() }}-{{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan
            </span>
            <div class="flex gap-2">
                {{ $orders->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

    @if($selectedOrder)
        <!-- Order Detail View -->
        <div id="order-detail" class="flex flex-col gap-4 animate-fade-in-up">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">receipt_long</span>
                Detail Pesanan: <span class="text-slate-500 dark:text-slate-400 font-normal">{{ $selectedOrder->order_number }}</span>
            </h2>
            <div class="bg-white dark:bg-surface-dark rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <!-- Top Info Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6 border-b border-slate-100 dark:border-slate-800">
                    <!-- Buyer Info -->
                    <div class="flex flex-col gap-3">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Info Pembeli</h3>
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 dark:text-blue-400 flex-shrink-0">
                                <span class="material-symbols-outlined">person</span>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-900 dark:text-white">{{ $selectedOrder->user->name }}</p>
                                <p class="text-sm text-slate-500">{{ $selectedOrder->user->profile?->company_name ?? 'Personal' }}</p>
                                <p class="text-sm text-slate-500 font-mono mt-1">{{ $selectedOrder->user->phone ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                    <!-- Shipping Address -->
                    <div class="flex flex-col gap-3">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Alamat Pengiriman</h3>
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-full bg-orange-50 dark:bg-orange-900/20 flex items-center justify-center text-orange-600 dark:text-orange-400 flex-shrink-0">
                                <span class="material-symbols-outlined">local_shipping</span>
                            </div>
                            <div>
                                <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">
                                    {{ $selectedOrder->user->addresses->first()->full_address ?? 'Alamat tidak tersedia' }}<br/>
                                    {{ $selectedOrder->user->addresses->first()->district ?? '' }}, {{ $selectedOrder->user->addresses->first()->city ?? '' }}<br/>
                                    {{ $selectedOrder->user->addresses->first()->province ?? '' }} {{ $selectedOrder->user->addresses->first()->postal_code ?? '' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- Order Status Summary -->
                    <div class="flex flex-col gap-3 bg-slate-50 dark:bg-slate-800/50 p-4 rounded-lg border border-slate-100 dark:border-slate-700">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-500">Metode Bayar</span>
                            <span class="text-sm font-medium text-slate-900 dark:text-white">{{ $selectedOrder->payment->payment_method ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-500">Tanggal Transaksi</span>
                            <span class="text-sm font-medium text-slate-900 dark:text-white">{{ $selectedOrder->created_at->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                        <div class="h-px bg-slate-200 dark:bg-slate-700 my-1"></div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Total Tagihan</span>
                            <span class="text-lg font-bold text-primary tabular-nums">Rp {{ number_format($selectedOrder->grand_total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                <!-- Product List Table -->
                <div class="p-6 pb-0">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Rincian Produk</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 dark:bg-slate-800/50 text-slate-500 dark:text-slate-400">
                            <tr>
                                <th class="px-6 py-3 font-medium w-[50%]">Produk</th>
                                <th class="px-6 py-3 font-medium text-right">Harga Satuan</th>
                                <th class="px-6 py-3 font-medium text-center">Kuantitas</th>
                                <th class="px-6 py-3 font-medium text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach($selectedOrder->items as $item)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="bg-slate-100 dark:bg-slate-800 rounded-md w-12 h-12 flex items-center justify-center flex-shrink-0" style='background-image: url("{{ $item->product->thumbnail->file_path ?? '' }}"); background-size: cover;'></div>
                                            <div>
                                                <p class="font-medium text-slate-900 dark:text-white">{{ $item->product->name }}</p>
                                                <p class="text-xs text-slate-500">SKU: {{ $item->product->sku ?? '-' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right tabular-nums text-slate-600 dark:text-slate-400">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-center font-medium text-slate-900 dark:text-white">{{ $item->quantity }}</td>
                                    <td class="px-6 py-4 text-right font-medium text-slate-900 dark:text-white tabular-nums">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Action Footer -->
                <div class="p-6 bg-slate-50 dark:bg-surface-dark border-t border-slate-200 dark:border-slate-700 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="flex items-center gap-2 text-slate-500 text-sm">
                        <span class="material-symbols-outlined text-[18px]">info</span>
                        <span>Update status pesanan dan informasikan nomor resi kepada pelanggan.</span>
                    </div>
                    <form action="{{ route('admin.orders.update-status', $selectedOrder->id) }}" method="POST" class="flex items-center w-full md:w-auto gap-3">
                        @csrf
                        @method('PATCH')
                        <div class="flex items-center gap-2">
                            <select name="status" class="block w-full border-slate-300 dark:border-slate-600 rounded-lg text-sm bg-white dark:bg-slate-800">
                                <option value="pending" {{ $selectedOrder->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $selectedOrder->status == 'paid' ? 'selected' : '' }}>Lunas</option>
                                <option value="cancelled" {{ $selectedOrder->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                        <div class="relative flex-1 md:w-64">
                            <label class="sr-only" for="resi">Nomor Resi Pengiriman</label>
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="material-symbols-outlined text-slate-400 text-[20px]">local_shipping</span>
                            </div>
                            <input name="tracking_number" class="block w-full pl-10 pr-3 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg leading-5 bg-white dark:bg-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm" id="resi" placeholder="Masukkan Nomor Resi / Tracking ID" type="text" value="{{ $selectedOrder->shipment->tracking_number ?? '' }}"/>
                        </div>
                        <button type="submit" class="inline-flex items-center px-6 py-2.5 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-primary hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all">
                            Simpan Update
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
    <!-- Footer Copyright -->
    <div class="text-center mt-8 pb-4 text-xs text-slate-400">
        © {{ date('Y') }} Grosir Kartu Perdana Admin Panel. All rights reserved.
    </div>
</div>

@if($selectedOrder)
<script>
    document.getElementById('order-detail').scrollIntoView({ behavior: 'smooth' });
</script>
@endif
@endsection
