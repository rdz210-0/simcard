@extends('layouts.admin')

@section('page-title', 'Tambah Role Baru')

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
                <a class="hover:text-primary transition-colors" href="{{ route('admin.roles.index') }}">Roles</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="font-medium text-slate-900 dark:text-white">Tambah Role</span>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Tambah Role Baru</h1>
                <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Definisikan role baru dan pilih hak akses yang
                    diberikan.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm font-medium">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.roles.store') }}" method="POST">
            @csrf
            <div
                class="bg-white dark:bg-surface-dark rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6 flex flex-col gap-6">
                <!-- Role Name -->
                <div class="flex flex-col gap-2">
                    <label for="name" class="text-sm font-semibold text-slate-700 dark:text-slate-200">Nama Role</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                        class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-slate-900 dark:text-white placeholder:text-slate-400"
                        placeholder="Contoh: Editor, Manager, dll." required>
                </div>

                <!-- Permissions -->
                <div class="flex flex-col gap-4">
                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-200">Pilih Permissions</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($permissions as $permission)
                            <label
                                class="flex items-center gap-3 p-3 rounded-lg border border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition-colors">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                    class="rounded border-slate-300 dark:border-slate-600 text-primary focus:ring-primary/20 bg-white dark:bg-slate-800">
                                <span
                                    class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $permission->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    @if($permissions->isEmpty())
                        <p
                            class="text-sm text-slate-500 italic bg-slate-50 dark:bg-slate-800/50 p-4 rounded-lg border border-dashed border-slate-200 dark:border-slate-700 text-center">
                            Belum ada permission. Silakan buat permission terlebih dahulu di menu
                            <a href="{{ route('admin.permissions.index') }}"
                                class="text-primary hover:underline">Permissions</a>.
                        </p>
                    @endif
                </div>

                <!-- Footer Actions -->
                <div class="flex justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-800">
                    <a href="{{ route('admin.roles.index') }}"
                        class="px-4 py-2 text-sm font-semibold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors">Batal</a>
                    <button type="submit"
                        class="px-6 py-2 bg-primary hover:bg-blue-600 border border-transparent rounded-lg text-sm font-semibold text-white transition-all shadow-sm">
                        Simpan Role
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection