@extends('layouts.app')

@section('content')
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#3858fa",
                        "background-light": "#f5f6f8",
                        "background-dark": "#0f1323",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                    borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
                },
            },
        }
    </script>

    <div
        class="layout-container flex h-full grow flex-col w-full bg-background-light dark:bg-background-dark font-display text-[#111218] dark:text-white antialiased">
        
        <main class="flex-grow w-full max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-wrap gap-2 px-4 py-2 mb-2">
                    <a class="text-[#5f668c] dark:text-gray-400 text-sm font-medium leading-normal hover:underline"
                        href="{{ route('home') }}">Beranda</a>
                    <span class="text-[#5f668c] dark:text-gray-500 text-sm font-medium leading-normal">/</span>
                    <a class="text-[#5f668c] dark:text-gray-400 text-sm font-medium leading-normal hover:underline"
                        href="#">Pengaturan</a>
                    <span class="text-[#5f668c] dark:text-gray-500 text-sm font-medium leading-normal">/</span>
                    <span class="text-[#111218] dark:text-white text-sm font-medium leading-normal">Profil Pengguna</span>
                </div>
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Sidebar Navigation -->
                    <aside class="w-full lg:w-64 flex-shrink-0">
                        <div
                            class="bg-white dark:bg-[#1a1f36] rounded-xl border border-[#e5e7eb] dark:border-gray-700 shadow-sm overflow-hidden sticky top-24">
                            <div class="p-4 border-b border-gray-100 dark:border-gray-800 lg:hidden">
                                <p class="font-semibold text-[#111218] dark:text-white">Menu Akun</p>
                            </div>
                            <nav class="flex flex-col p-2 gap-1">
                                <a class="flex items-center gap-3 px-3 py-2.5 text-[#5f668c] hover:text-[#111218] hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-[#2d3348] dark:hover:text-white rounded-lg font-medium transition-colors"
                                    href="{{ route('profile.index') }}">
                                    <span class="material-symbols-outlined text-[20px]">person</span>
                                    <span class="text-sm">Profil Saya</span>
                                </a>
                                <a class="flex items-center gap-3 px-3 py-2.5 bg-primary/10 text-primary dark:bg-primary/20 dark:text-blue-300 rounded-lg font-medium transition-colors"
                                    href="{{ route('profile.address') }}">
                                    <span class="material-symbols-outlined text-[20px]">location_on</span>
                                    <span class="text-sm">Alamat</span>
                                </a>
                                <a class="flex items-center gap-3 px-3 py-2.5 text-[#5f668c] hover:text-[#111218] hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-[#2d3348] dark:hover:text-white rounded-lg font-medium transition-colors"
                                    href="{{ route('orders.index') }}">
                                    <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                                    <span class="text-sm">Pesanan Saya</span>
                                </a>
                                <a class="flex items-center gap-3 px-3 py-2.5 text-[#5f668c] hover:text-[#111218] hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-[#2d3348] dark:hover:text-white rounded-lg font-medium transition-colors"
                                    href="#">
                                    <span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
                                    <span class="text-sm">Dompet</span>
                                </a>
                                <div class="h-px bg-gray-100 dark:bg-gray-700 my-1 mx-2"></div>
                                <form method="POST" action="{{ route('logout') }}" id="logout-form-profile" class="hidden">
                                    @csrf</form>
                                <a class="flex items-center gap-3 px-3 py-2.5 text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20 rounded-lg font-medium transition-colors cursor-pointer"
                                    onclick="event.preventDefault(); document.getElementById('logout-form-profile').submit();">
                                    <span class="material-symbols-outlined text-[20px]">logout</span>
                                    <span class="text-sm">Keluar</span>
                                </a>
                            </nav>
                        </div>
                    </aside>
                <!-- Main Content Area -->
                <section class="flex-1 min-w-0">
                    <!-- Breadcrumbs -->
                    <div class="flex flex-wrap gap-2 items-center text-sm mb-6">
                        <a class="text-[#5f668c] dark:text-gray-400 font-medium hover:text-primary transition-colors"
                            href="#">Akun Saya</a>
                        <span class="text-[#5f668c] dark:text-gray-600 font-medium">/</span>
                        <span class="text-[#111218] dark:text-white font-medium">Daftar Alamat</span>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Header Section -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                        <div>
                            <h2 class="text-2xl sm:text-3xl font-bold text-[#111218] dark:text-white tracking-tight">Daftar
                                Alamat</h2>
                            <p class="text-[#5f668c] dark:text-gray-400 text-sm mt-1">Kelola alamat pengiriman untuk toko
                                dan gudang Anda.</p>
                        </div>
                        <button type="button"
                            class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-blue-700 text-white rounded-lg px-5 py-2.5 text-sm font-bold shadow-sm transition-all active:scale-95"
                            data-bs-toggle="modal" data-bs-target="#addAddressModal">
                            <span class="material-symbols-outlined text-[20px]">add</span>
                            <span>Tambah Alamat Baru</span>
                        </button>
                    </div>

                    <!-- Search/Filter Bar -->
                    <div class="relative mb-6">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-gray-400">search</span>
                        </div>
                        <input
                            class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 dark:border-gray-700 rounded-lg leading-5 bg-white dark:bg-[#1a1d2d] text-gray-900 dark:text-gray-100 placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary sm:text-sm"
                            placeholder="Cari alamat, penerima, atau nomor telepon..." type="text" />
                    </div>
                    <!-- Address List Grid -->
                    <div class="grid grid-cols-1 gap-4">
                        @forelse($addresses as $address)
                            <div
                                class="bg-white dark:bg-[#1a1d2d] rounded-xl border {{ $address->is_default ? 'border-primary dark:border-primary/50' : 'border-gray-200 dark:border-gray-800' }} p-5 sm:p-6 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow">
                                @if($address->is_default)
                                    <div class="absolute top-0 right-0">
                                        <div class="bg-primary text-white text-xs font-bold px-3 py-1 rounded-bl-lg">Utama</div>
                                    </div>
                                @endif
                                <div class="flex flex-col sm:flex-row justify-between items-start gap-4">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3 mb-2">
                                            <span
                                                class="text-sm font-bold text-gray-500 uppercase tracking-wider">{{ $address->label }}</span>
                                            <div class="h-4 w-px bg-gray-300 dark:bg-gray-600"></div>
                                            <h3 class="text-lg font-bold text-[#111218] dark:text-white">
                                                {{ $address->receiver_name }}</h3>
                                        </div>
                                        <div class="text-[#111218] dark:text-gray-300 font-medium mb-1">
                                            {{ $address->receiver_phone }}</div>
                                        <p class="text-[#5f668c] dark:text-gray-400 text-sm leading-relaxed max-w-2xl">
                                            {{ $address->full_address }}
                                        </p>
                                    </div>
                                    <div
                                        class="flex flex-row sm:flex-col gap-2 shrink-0 w-full sm:w-auto mt-2 sm:mt-0 pt-4 sm:pt-0 border-t sm:border-t-0 border-gray-100 dark:border-gray-700">
                                        <button
                                            class="flex-1 sm:flex-none flex items-center justify-center gap-2 text-primary font-bold text-sm bg-primary/10 hover:bg-primary/20 px-4 py-2 rounded-lg transition-colors">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                            Ubah
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div
                                class="bg-white dark:bg-[#1a1d2d] rounded-xl border border-dashed border-gray-300 dark:border-gray-700 p-12 text-center">
                                <span class="material-symbols-outlined text-5xl text-gray-300 mb-4">location_off</span>
                                <p class="text-gray-500">Belum ada alamat tersimpan.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>
        </main>
    </div>

    <!-- Add Address Modal -->
    <div class="modal fade" id="addAddressModal" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-xl border-0 shadow-lg dark:bg-[#1a1f36]">
                <div class="modal-header border-b border-gray-100 dark:border-gray-800 p-6">
                    <h5 class="modal-title font-bold text-xl text-[#111218] dark:text-white" id="addAddressModalLabel">
                        Tambah Alamat Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('profile.address.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-[#111218] dark:text-white mb-2">Label
                                    Alamat</label>
                                <input type="text" name="label"
                                    class="form-control rounded-lg border-gray-200 dark:border-gray-700 dark:bg-[#2d3348] dark:text-white focus:border-primary focus:ring-primary"
                                    placeholder="Contoh: Rumah, Kantor, Toko" required>
                            </div>
                            <div class="col-span-1">
                                <label class="block text-sm font-medium text-[#111218] dark:text-white mb-2">Nama
                                    Penerima</label>
                                <input type="text" name="receiver_name"
                                    class="form-control rounded-lg border-gray-200 dark:border-gray-700 dark:bg-[#2d3348] dark:text-white focus:border-primary focus:ring-primary"
                                    required>
                            </div>
                            <div class="col-span-1">
                                <label class="block text-sm font-medium text-[#111218] dark:text-white mb-2">Nomor
                                    Telepon</label>
                                <input type="tel" name="receiver_phone"
                                    class="form-control rounded-lg border-gray-200 dark:border-gray-700 dark:bg-[#2d3348] dark:text-white focus:border-primary focus:ring-primary"
                                    required>
                            </div>
                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-[#111218] dark:text-white mb-2">Alamat
                                    Lengkap</label>
                                <textarea name="full_address" rows="3"
                                    class="form-control rounded-lg border-gray-200 dark:border-gray-700 dark:bg-[#2d3348] dark:text-white focus:border-primary focus:ring-primary"
                                    placeholder="Nama Jalan, Gedung, No. Rumah" required></textarea>
                            </div>
                            <div class="col-span-1 md:col-span-2">
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" name="is_default" value="1" id="is_default"
                                        class="rounded border-gray-300 text-primary focus:ring-primary">
                                    <label for="is_default" class="text-sm text-[#5f668c] dark:text-gray-400">Jadikan alamat
                                        utama</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-t border-gray-100 dark:border-gray-800 p-6">
                        <button type="button"
                            class="px-6 py-2.5 rounded-lg text-sm font-medium text-[#5f668c] dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit"
                            class="px-6 py-2.5 rounded-lg text-sm font-bold text-white bg-primary hover:bg-blue-700 shadow-md transition-all">Simpan
                            Alamat</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection