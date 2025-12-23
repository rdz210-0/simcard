@extends('layouts.admin')

@section('page-title', 'Kelola Roles')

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

    <div class="max-w-7xl mx-auto px-6 py-8 flex flex-col gap-6 font-display antialiased text-slate-900 dark:text-white">
        <div class="flex flex-col gap-1">
            <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 mb-2">
                <a class="hover:text-primary transition-colors" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="font-medium text-slate-900 dark:text-white">Roles</span>
            </div>
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Kelola Roles</h1>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Daftar role dan hak akses untuk pengguna
                        admin panel.</p>
                </div>
                <a href="{{ route('admin.roles.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-primary hover:bg-blue-600 border border-transparent rounded-lg text-sm font-semibold text-white transition-all shadow-sm">
                    <span class="material-symbols-outlined text-[20px]">add</span>
                    Role Baru
                </a>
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
                            <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200 whitespace-nowrap w-48">
                                Nama Role</th>
                            <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200">Permissions</th>
                            <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200 text-right w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($roles as $role)
                            <tr class="group hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                <td class="px-6 py-4 font-bold text-slate-900 dark:text-white">{{ $role->name }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-1">
                                        @forelse($role->permissions as $permission)
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-blue-50 text-blue-700 dark:bg-blue-500/10 dark:text-blue-400 border border-blue-100 dark:border-blue-900/50">
                                                {{ $permission->name }}
                                            </span>
                                        @empty
                                            <span class="text-slate-400 italic">Tidak ada permission</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.roles.edit', $role->id) }}"
                                            class="p-1.5 rounded-lg hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-500 hover:text-primary transition-colors">
                                            <span class="material-symbols-outlined text-[20px]">edit</span>
                                        </a>
                                        <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus role ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-1.5 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/10 text-slate-500 hover:text-red-500 transition-colors">
                                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-slate-500 dark:text-slate-400">Belum ada role
                                    yang dibuat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection