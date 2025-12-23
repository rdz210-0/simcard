@extends('layouts.app')

@section('content')
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    "primary": "#607afb",
                    "primary-dark": "#4a62d9",
                    "background-light": "#f5f6f8",
                    "background-dark": "#0f1323",
                    "card-dark": "#1a1f36",
                    "text-main": "#111218",
                    "text-sub": "#5f668c",
                },
                fontFamily: {
                    "display": ["Inter", "sans-serif"],
                    "sans": ["Inter", "sans-serif"],
                },
                borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
            },
        },
    }
</script>

<div class="layout-container flex h-full grow flex-col w-full bg-background-light dark:bg-background-dark font-display text-[#111218] dark:text-white antialiased">
    <main class="flex-grow w-full max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Breadcrumbs -->
        <div class="flex flex-wrap gap-2 px-4 py-2 mb-6">
            <a class="text-[#5f668c] dark:text-gray-400 text-sm font-medium leading-normal hover:underline" href="{{ route('home') }}">Beranda</a>
            <span class="text-[#5f668c] dark:text-gray-500 text-sm font-medium leading-normal">/</span>
            <a class="text-[#5f668c] dark:text-gray-400 text-sm font-medium leading-normal hover:underline" href="{{ route('profile.index') }}">Pengaturan</a>
            <span class="text-[#5f668c] dark:text-gray-500 text-sm font-medium leading-normal">/</span>
            <span class="text-[#111218] dark:text-white text-sm font-medium leading-normal">Pesanan Saya</span>
        </div>

        <div class="flex flex-col lg:flex-row gap-6">

            <!-- Main Content Area -->
            <div class="flex-1 min-w-0">
                <div class="flex flex-col gap-2 mb-6">
                    <h1 class="text-text-main dark:text-white text-3xl font-black tracking-tight">Pesanan Saya</h1>
                    <p class="text-text-sub dark:text-gray-400">Kelola dan lacak pesanan grosir kartu perdana Anda di sini.</p>
                </div>

                <div class="bg-white dark:bg-card-dark rounded-xl border border-[#dbdde6] dark:border-gray-800 shadow-sm overflow-hidden">
                    <div class="border-b border-[#dbdde6] dark:border-gray-800 overflow-x-auto">
                        <div class="flex w-max min-w-full px-4">
                            @php
                                $currentStatus = request('status');
                                $tabs = [
                                    '' => 'Semua',
                                    'pending' => 'Belum Bayar',
                                    'packed' => 'Dikemas',
                                    'shipped' => 'Dikirim',
                                    'paid' => 'Selesai',
                                    'cancelled' => 'Dibatalkan',
                                ];
                            @endphp
                            @foreach($tabs as $val => $label)
                                <a href="{{ route('orders.index', array_merge(request()->query(), ['status' => $val, 'page' => 1])) }}" 
                                   class="relative px-4 py-4 text-sm {{ $currentStatus == $val ? 'font-bold text-primary border-b-[3px] border-primary' : 'font-medium text-text-sub dark:text-gray-400 border-b-[3px] border-transparent hover:text-text-main dark:hover:text-white' }} transition-colors whitespace-nowrap">
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <form action="{{ route('orders.index') }}" method="GET" class="p-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-[2fr_1.5fr_1fr] gap-4 bg-background-light/50 dark:bg-black/20">
                        @if(request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}">
                        @endif
                        <div class="relative group">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-text-sub dark:text-gray-500 material-symbols-outlined">search</span>
                            <input name="search" value="{{ request('search') }}" class="w-full bg-white dark:bg-gray-900 border border-[#dbdde6] dark:border-gray-700 rounded-lg h-11 pl-10 pr-4 text-sm text-text-main dark:text-white placeholder:text-text-sub focus:ring-1 focus:ring-primary focus:border-primary" placeholder="Cari No. Invoice atau Nama Produk"/>
                        </div>
                        <div class="relative group">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-text-sub dark:text-gray-500 material-symbols-outlined">calendar_today</span>
                            <input type="date" name="date" value="{{ request('date') }}" class="w-full bg-white dark:bg-gray-900 border border-[#dbdde6] dark:border-gray-700 rounded-lg h-11 pl-10 pr-4 text-sm text-text-main dark:text-white placeholder:text-text-sub focus:ring-1 focus:ring-primary focus:border-primary" placeholder="Semua Tanggal"/>
                        </div>
                        <div class="flex justify-end gap-2">
                            @if(request()->anyFilled(['search', 'date']))
                                <a href="{{ route('orders.index', ['status' => request('status')]) }}" class="flex items-center justify-center bg-gray-100 dark:bg-gray-800 border border-[#dbdde6] dark:border-gray-700 text-text-main dark:text-white font-medium text-sm rounded-lg px-4 h-11 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                                    Reset
                                </a>
                            @endif
                            <button type="submit" class="w-full md:w-auto flex items-center justify-center gap-2 bg-primary dark:bg-primary text-white font-medium text-sm rounded-lg px-6 h-11 hover:bg-primary-dark transition-colors">
                                <span class="material-symbols-outlined text-[20px]">filter_list</span>
                                Filter
                            </button>
                        </div>
                    </form>

                    <div class="flex flex-col divide-y divide-[#dbdde6] dark:divide-gray-800">
                        @forelse($orders as $order)
                            <div class="flex flex-col p-6 bg-white dark:bg-card-dark hover:bg-gray-50 dark:hover:bg-[#1f253e] transition-colors group">
                                <div class="flex flex-wrap justify-between items-start gap-4 mb-4">
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4">
                                        <div class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-primary text-[20px]">receipt_long</span>
                                            <span class="text-sm font-bold text-text-main dark:text-white">{{ $order->order_number }}</span>
                                        </div>
                                        <span class="hidden sm:inline text-gray-300 dark:text-gray-600">|</span>
                                        <span class="text-sm text-text-sub dark:text-gray-400">{{ $order->created_at->translatedFormat('d F Y') }}</span>
                                    </div>
                                    @php
                                        $statusClasses = [
                                            'pending' => 'bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-300 border-orange-200 dark:border-orange-800',
                                            'paid' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 border-blue-200 dark:border-blue-800',
                                            'cancelled' => 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400 border-gray-200 dark:border-gray-700',
                                        ];
                                        $statusLabels = [
                                            'pending' => 'Belum Bayar',
                                            'paid' => 'Selesai',
                                            'cancelled' => 'Dibatalkan',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $statusClasses[$order->status] ?? $statusClasses['pending'] }} border">
                                        @if($order->status === 'paid')
                                            <span class="size-1.5 rounded-full bg-blue-500"></span>
                                        @elseif($order->status === 'pending')
                                            <span class="material-symbols-outlined text-[14px]">schedule</span>
                                        @endif
                                        {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                    </span>
                                </div>
                                <div class="flex flex-col md:flex-row gap-6">
                                    <div class="flex gap-4 flex-1">
                                        @if($order->items->count() > 0)
                                            @php $firstItem = $order->items->first(); @endphp
                                            <div class="size-20 shrink-0 rounded-lg bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 bg-center bg-cover" style="background-image: url('{{ $firstItem->product->thumbnail->file_path ?? 'https://via.placeholder.com/80' }}');"></div>
                                            <div class="flex flex-col gap-1">
                                                <h3 class="text-base font-semibold text-text-main dark:text-white line-clamp-2">{{ $firstItem->product->name }}</h3>
                                                <p class="text-sm text-text-sub dark:text-gray-400">{{ $firstItem->quantity }} pcs x Rp {{ number_format($firstItem->price, 0, ',', '.') }}</p>
                                                @if($order->items->count() > 1)
                                                    <p class="text-xs text-text-sub dark:text-gray-500 mt-1">+ {{ $order->items->count() - 1 }} Produk lainnya</p>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex flex-row md:flex-col justify-between md:items-end gap-2 md:pl-6 md:border-l border-gray-100 dark:border-gray-700 min-w-[160px]">
                                        <div class="flex flex-col md:text-right">
                                            <span class="text-xs text-text-sub dark:text-gray-400">Total Belanja</span>
                                            <span class="text-lg font-bold text-primary">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex gap-3 mt-2 items-center">
                                            @if($order->status === 'pending')
                                                <a class="text-text-sub hover:text-text-main dark:hover:text-white font-medium text-sm" href="#">Batalkan</a>
                                                <a href="{{ route('payment.show', $order->id) }}" class="bg-primary hover:bg-primary-dark text-white text-sm font-bold py-1.5 px-4 rounded-lg transition-colors shadow-sm shadow-primary/30">
                                                    Bayar Sekarang
                                                </a>
                                            @else
                                                <a class="text-text-sub hover:text-text-main dark:hover:text-white font-medium text-sm" href="{{ route('invoice', $order->id) }}">Lihat Detail</a>
                                                <button class="bg-primary hover:bg-primary-dark text-white text-sm font-bold py-1.5 px-4 rounded-lg transition-colors shadow-sm shadow-primary/30">
                                                    Beli Lagi
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="flex flex-col items-center justify-center p-12 text-center">
                                <span class="material-symbols-outlined text-6xl text-gray-300 dark:text-gray-600 mb-4">shopping_bag</span>
                                <h3 class="text-xl font-bold text-text-main dark:text-white">Belum Ada Pesanan</h3>
                                <p class="text-text-sub dark:text-gray-400 mt-2">Anda belum memiliki riwayat pesanan.</p>
                                <a href="{{ route('catalog') }}" class="mt-6 bg-primary hover:bg-primary-dark text-white font-bold py-2 px-6 rounded-lg transition-colors">
                                    Mulai Belanja
                                </a>
                            </div>
                        @endforelse
                    </div>

                    @if($orders->hasPages())
                        <div class="p-4 border-t border-[#dbdde6] dark:border-gray-800 flex items-center justify-between bg-white dark:bg-card-dark">
                            <p class="text-sm text-text-sub dark:text-gray-400 hidden sm:block">
                                Menampilkan <span class="font-semibold text-text-main dark:text-white">{{ $orders->firstItem() }}-{{ $orders->lastItem() }}</span> dari <span class="font-semibold text-text-main dark:text-white">{{ $orders->total() }}</span> pesanan
                            </p>
                            <div class="flex items-center gap-2 w-full sm:w-auto justify-between sm:justify-end">
                                {{ $orders->appends(request()->query())->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
