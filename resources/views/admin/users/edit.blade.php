@extends('layouts.admin')

@section('page-title', 'Atur Role User')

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

    <div class="max-w-3xl mx-auto px-6 py-8 flex flex-col gap-6 font-display antialiased text-slate-900 dark:text-white">
        <div class="flex flex-col gap-1">
            <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 mb-2">
                <a class="hover:text-primary transition-colors" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <a class="hover:text-primary transition-colors" href="{{ route('admin.users.index') }}">Users</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="font-medium text-slate-900 dark:text-white">Atur Role</span>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Atur Role: {{ $user->name }}</h1>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Pilih satu atau lebih role untuk diberikan kepada user ini.</p>
        </div>

        <div class="bg-white dark:bg-surface-dark rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="p-6 flex flex-col gap-6">
                @csrf
                @method('PATCH')

                <div class="space-y-4">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200">Daftar Roles</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($roles as $role)
                            <label class="relative flex items-start p-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition-all group has-[:checked]:bg-primary/5 has-[:checked]:border-primary">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" name="roles[]" value="{{ $role->name }}" 
                                        {{ in_array($role->id, $userRoles) ? 'checked' : '' }}
                                        class="w-4 h-4 text-primary border-slate-300 rounded focus:ring-primary/20">
                                </div>
                                <div class="ml-3 text-sm">
                                    <span class="font-bold text-slate-900 dark:text-white block">{{ $role->name }}</span>
                                    <span class="text-slate-500 dark:text-slate-400 text-xs">Berikan hak akses sebagai {{ $role->name }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100 dark:border-slate-800">
                    <a href="{{ route('admin.users.index') }}" 
                        class="px-4 py-2 text-sm font-semibold text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
                        Batal
                    </a>
                    <button type="submit" 
                        class="px-6 py-2 bg-primary hover:bg-blue-600 border border-transparent rounded-lg text-sm font-semibold text-white transition-all shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
