@extends('layouts.admin')

@section('page-title', 'Kelola Permissions')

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
                    borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
                },
            },
        }
    </script>

    <div
        class="max-w-7xl mx-auto px-6 py-8 flex flex-col lg:flex-row gap-6 font-display antialiased text-slate-900 dark:text-white">
        <!-- Left Column: Permission List -->
        <div class="flex-1 flex flex-col gap-6">
            <div class="flex flex-col gap-1">
                <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 mb-2">
                    <a class="hover:text-primary transition-colors" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                    <span class="font-medium text-slate-900 dark:text-white">Permissions</span>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Kelola Permissions</h1>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Daftar semua permission yang tersedia dalam
                        sistem.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
                    <span class="block sm:inline text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <div
                class="bg-white dark:bg-surface-dark rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
                                <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200">Nama Permission</th>
                                <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200">Guard</th>
                                <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse($permissions as $permission)
                                <tr class="group hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                                            {{ $permission->name }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-500 dark:text-slate-400">{{ $permission->guard_name }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <form action="{{ route('admin.permissions.destroy', $permission->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus permission ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-1.5 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/10 text-slate-500 hover:text-red-500 transition-colors">
                                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-slate-500 dark:text-slate-400">Belum ada
                                        permission yang dibuat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Column: Add Permission Form -->
        <div class="w-full lg:w-80 flex-shrink-0">
            <div
                class="bg-white dark:bg-surface-dark rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6 sticky top-24">
                <h2 class="text-base font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">add_circle</span>
                    Tambah Permission
                </h2>
                <form action="{{ route('admin.permissions.store') }}" method="POST" class="flex flex-col gap-4">
                    @csrf
                    <div class="flex flex-col gap-2">
                        <label for="name" class="text-xs font-bold uppercase tracking-wider text-slate-400">Nama
                            Permission</label>
                        <input type="text" name="name" id="name"
                            class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-slate-900 dark:text-white placeholder:text-slate-400"
                            placeholder="e.g. manage-orders" required>
                        <p class="text-[11px] text-slate-500 mt-1 italic">Gunakan kebab-case untuk nama permission.</p>
                    </div>
                    <button type="submit"
                        class="w-full py-2.5 bg-primary hover:bg-blue-600 border border-transparent rounded-lg text-sm font-semibold text-white transition-all shadow-sm">
                        Simpan Permission
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection