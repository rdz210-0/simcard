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
                        "background-light": "#f5f6f8",
                        "background-dark": "#0f1323",
                    },
                    fontFamily: {
                        "display": ["Inter"]
                    },
                    borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
                },
            },
        }
    </script>

    <div class="layout-container flex h-full grow flex-col w-full bg-background-light dark:bg-background-dark font-display">
        <div class="px-4 md:px-8 lg:px-12 xl:px-24 flex flex-1 justify-center py-5">
            <div class="layout-content-container flex flex-col max-w-[1280px] flex-1">
                <div class="flex flex-wrap gap-2 px-4 py-2 mb-2">
                    <a class="text-[#5f668c] dark:text-gray-400 text-sm font-medium leading-normal hover:underline"
                        href="{{ route('home') }}">Beranda</a>
                    <span class="text-[#5f668c] dark:text-gray-500 text-sm font-medium leading-normal">/</span>
                    <a class="text-[#5f668c] dark:text-gray-400 text-sm font-medium leading-normal hover:underline"
                        href="#">Pengaturan</a>
                    <span class="text-[#5f668c] dark:text-gray-500 text-sm font-medium leading-normal">/</span>
                    <span class="text-[#111218] dark:text-white text-sm font-medium leading-normal">Profil Pengguna</span>
                </div>

                @if(session('success'))
                    <div class="mx-4 mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mx-4 mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-xl">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="flex flex-col lg:flex-row gap-6 px-4 pt-4">
                    <aside class="w-full lg:w-64 flex-shrink-0">
                        <div
                            class="bg-white dark:bg-[#1a1f36] rounded-xl border border-[#e5e7eb] dark:border-gray-700 shadow-sm overflow-hidden sticky top-24">
                            <div class="p-4 border-b border-gray-100 dark:border-gray-800 lg:hidden">
                                <p class="font-semibold text-[#111218] dark:text-white">Menu Akun</p>
                            </div>
                            <nav class="flex flex-col p-2 gap-1">
                                <a class="flex items-center gap-3 px-3 py-2.5 bg-primary/10 text-primary dark:bg-primary/20 dark:text-blue-300 rounded-lg font-medium transition-colors"
                                    href="{{ route('profile.index') }}">
                                    <span class="material-symbols-outlined text-[20px]">person</span>
                                    <span class="text-sm">Profil Saya</span>
                                </a>
                                <a class="flex items-center gap-3 px-3 py-2.5 text-[#5f668c] hover:text-[#111218] hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-[#2d3348] dark:hover:text-white rounded-lg font-medium transition-colors"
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
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap justify-between gap-3 pb-6">
                            <div class="flex min-w-72 flex-col gap-2">
                                <h1
                                    class="text-[#111218] dark:text-white text-3xl font-bold leading-tight tracking-[-0.033em]">
                                    Profil Pengguna</h1>
                                <p class="text-[#5f668c] dark:text-gray-400 text-base font-normal leading-normal">
                                    Kelola informasi pribadi dan detail akun grosir Anda.</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                            <div class="xl:col-span-1">
                                <div
                                    class="bg-white dark:bg-[#1a1f36] rounded-xl border border-[#e5e7eb] dark:border-gray-700 shadow-sm p-6 flex flex-col items-center text-center">
                                    <div class="relative group">
                                        <div id="profile-photo-preview"
                                            class="bg-center bg-no-repeat aspect-square bg-cover rounded-full h-32 w-32 mb-4 ring-4 ring-background-light dark:ring-background-dark"
                                            style='background-image: url("{{ $user->profile?->profile_photo ? asset('storage/' . $user->profile->profile_photo) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name ?? 'User') . '&background=607afb&color=fff' }}");'>
                                        </div>
                                        <button type="button" id="trigger-photo-upload"
                                            class="absolute bottom-2 right-2 bg-primary hover:bg-primary/90 text-white p-2 rounded-full shadow-lg transition-all transform hover:scale-105"
                                            title="Ubah Foto">
                                            <span class="material-symbols-outlined text-sm">edit</span>
                                        </button>
                                    </div>
                                    <h3 class="text-[#111218] dark:text-white text-xl font-bold leading-tight">
                                        {{ $user->name ?? 'Budi Santoso' }}
                                    </h3>
                                    <div
                                        class="mt-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-primary dark:bg-primary/20 dark:text-blue-200">
                                        Member Grosir B2B
                                    </div>
                                    <p class="text-[#5f668c] dark:text-gray-400 text-sm mt-4">JPG, PNG atau GIF.
                                        Maksimal 2MB.</p>
                                    <button type="button" id="trigger-photo-upload-alt"
                                        class="mt-6 w-full flex items-center justify-center gap-2 rounded-lg h-10 px-4 border border-[#e5e7eb] dark:border-gray-700 bg-white dark:bg-[#2d3348] text-[#111218] dark:text-white text-sm font-medium hover:bg-gray-50 dark:hover:bg-[#373e56] transition-colors">
                                        <span class="material-symbols-outlined text-lg">upload</span>
                                        <span>Upload Foto Baru</span>
                                    </button>
                                </div>
                                <div
                                    class="bg-white dark:bg-[#1a1f36] rounded-xl border border-[#e5e7eb] dark:border-gray-700 shadow-sm p-6 mt-6">
                                    <h4 class="text-[#111218] dark:text-white font-bold mb-4">Status Akun</h4>
                                    <div
                                        class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-800">
                                        <span class="text-[#5f668c] dark:text-gray-400 text-sm">Tipe Member</span>
                                        <span class="text-[#111218] dark:text-white text-sm font-medium">Gold</span>
                                    </div>
                                    <div
                                        class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-800">
                                        <span class="text-[#5f668c] dark:text-gray-400 text-sm">Bergabung Sejak</span>
                                        <span
                                            class="text-[#111218] dark:text-white text-sm font-medium">{{ $user->created_at->format('M Y') ?? 'Jan 2023' }}</span>
                                    </div>
                                    <div class="flex items-center justify-between py-2">
                                        <span class="text-[#5f668c] dark:text-gray-400 text-sm">Verifikasi</span>
                                        <span class="text-green-600 text-sm font-medium flex items-center gap-1">
                                            <span class="material-symbols-outlined text-sm">verified</span>
                                            Terverifikasi
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="xl:col-span-2">
                                <div
                                    class="bg-white dark:bg-[#1a1f36] rounded-xl border border-[#e5e7eb] dark:border-gray-700 shadow-sm p-6 md:p-8">
                                    <div class="flex items-center gap-3 mb-6">
                                        <button type="button" id="edit-profile-btn"
                                            class="flex items-center gap-2 px-3 py-1.5 bg-gray-100 hover:bg-gray-200 dark:bg-[#2d3348] dark:hover:bg-[#373e56] text-[#111218] dark:text-white rounded-lg text-sm font-medium transition-colors">
                                            <span class="material-symbols-outlined text-lg" id="edit-icon">edit</span>
                                            <span id="edit-text">Edit</span>
                                        </button>
                                        <h3 class="text-[#111218] dark:text-white text-xl font-bold">Informasi Pribadi</h3>
                                    </div>
                                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data"
                                        class="flex flex-col gap-6" id="profile-form">
                                        @csrf
                                        <input type="file" name="profile_photo" id="profile_photo_input" class="hidden"
                                            accept="image/*">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <label class="flex flex-col flex-1">
                                                <p
                                                    class="text-[#111218] dark:text-white text-sm font-medium leading-normal pb-2">
                                                    Nama Lengkap</p>
                                                <input
                                                    class="form-input flex w-full rounded-lg border border-[#dbdde6] dark:border-gray-600 bg-white dark:bg-[#2d3348] text-[#111218] dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/20 focus:border-primary h-11 px-4 text-sm font-normal transition-all"
                                                    placeholder="Masukkan nama lengkap" type="text" name="name"
                                                    value="{{ old('name', $user->name) }}" disabled />
                                            </label>
                                            <label class="flex flex-col flex-1">
                                                <p
                                                    class="text-[#111218] dark:text-white text-sm font-medium leading-normal pb-2">
                                                    Tanggal Lahir</p>
                                                <div class="relative">
                                                    <input
                                                        class="form-input flex w-full rounded-lg border border-[#dbdde6] dark:border-gray-600 bg-white dark:bg-[#2d3348] text-[#111218] dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/20 focus:border-primary h-11 px-4 text-sm font-normal transition-all"
                                                        type="date" name="date_of_birth"
                                                        value="{{ old('date_of_birth', $user->profile?->date_of_birth ? $user->profile->date_of_birth->format('Y-m-d') : '') }}"
                                                        disabled />
                                                </div>
                                            </label>
                                        </div>
                                        <div>
                                            <p
                                                class="text-[#111218] dark:text-white text-sm font-medium leading-normal pb-3">
                                                Jenis Kelamin</p>
                                            <div class="flex gap-4">
                                                <label
                                                    class="flex items-center gap-3 cursor-pointer p-3 border border-[#dbdde6] dark:border-gray-600 rounded-lg has-[:checked]:border-primary has-[:checked]:bg-primary/5 dark:has-[:checked]:bg-primary/10 transition-colors flex-1 md:flex-none md:w-40">
                                                    <input {{ old('gender', $user->profile?->gender) === 'male' ? 'checked' : '' }}
                                                        class="text-primary focus:ring-primary border-gray-300 dark:border-gray-600"
                                                        name="gender" type="radio" value="male" disabled />
                                                    <span class="text-sm text-[#111218] dark:text-white">Pria</span>
                                                </label>
                                                <label
                                                    class="flex items-center gap-3 cursor-pointer p-3 border border-[#dbdde6] dark:border-gray-600 rounded-lg has-[:checked]:border-primary has-[:checked]:bg-primary/5 dark:has-[:checked]:bg-primary/10 transition-colors flex-1 md:flex-none md:w-40">
                                                    <input {{ old('gender', $user->profile?->gender) === 'female' ? 'checked' : '' }}
                                                        class="text-primary focus:ring-primary border-gray-300 dark:border-gray-600"
                                                        name="gender" type="radio" value="female" disabled />
                                                    <span class="text-sm text-[#111218] dark:text-white">Wanita</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="h-px bg-gray-100 dark:bg-gray-700 my-2"></div>
                                        <h3 class="text-[#111218] dark:text-white text-xl font-bold">Kontak & Keamanan</h3>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <label class="flex flex-col flex-1">
                                                <p
                                                    class="text-[#111218] dark:text-white text-sm font-medium leading-normal pb-2">
                                                    Nomor WhatsApp</p>
                                                <div class="relative flex w-full">
                                                    <div
                                                        class="flex items-center justify-center px-3 border border-r-0 border-[#dbdde6] dark:border-gray-600 bg-gray-50 dark:bg-[#373e56] rounded-l-lg text-sm text-[#5f668c] dark:text-gray-300 font-medium">
                                                        +62
                                                    </div>
                                                    <input
                                                        class="form-input flex w-full rounded-r-lg border border-[#dbdde6] dark:border-gray-600 bg-white dark:bg-[#2d3348] text-[#111218] dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/20 focus:border-primary h-11 px-4 text-sm font-normal transition-all"
                                                        placeholder="8xx-xxxx-xxxx" type="tel" name="phone"
                                                        value="{{ old('phone', $user->phone) }}" disabled />
                                                </div>
                                            </label>
                                            <label class="flex flex-col flex-1">
                                                <p
                                                    class="text-[#111218] dark:text-white text-sm font-medium leading-normal pb-2">
                                                    Email</p>
                                                <div class="relative">
                                                    <input
                                                        class="form-input flex w-full rounded-lg border border-[#dbdde6] dark:border-gray-600 bg-gray-50 dark:bg-[#1e2330] text-[#5f668c] dark:text-gray-400 focus:outline-0 focus:ring-0 cursor-not-allowed h-11 px-4 text-sm font-normal transition-all"
                                                        readonly="" type="email"
                                                        value="{{ $user->email ?? 'budi.santoso@email.com' }}" />
                                                    <span
                                                        class="absolute right-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400 text-lg"
                                                        title="Email terverifikasi">lock</span>
                                                </div>
                                                <p class="text-xs text-[#5f668c] dark:text-gray-500 mt-1">Hubungi admin
                                                    untuk mengubah email.</p>
                                            </label>
                                        </div>
                                        <div id="form-actions"
                                            class="hidden flex items-center justify-end gap-4 mt-8 pt-4 border-t border-gray-100 dark:border-gray-700">
                                            <button
                                                class="px-6 py-2.5 rounded-lg text-sm font-medium text-[#5f668c] dark:text-gray-300 hover:text-[#111218] dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
                                                type="button" id="cancel-edit-btn">
                                                Batal
                                            </button>
                                            <button
                                                class="px-6 py-2.5 rounded-lg text-sm font-bold text-white bg-primary hover:bg-primary/90 shadow-md shadow-primary/20 transition-all flex items-center gap-2"
                                                type="submit">
                                                <span class="material-symbols-outlined text-lg">save</span>
                                                Simpan Perubahan
                                            </button>
                                        </div>
                                    </form>

                                    <script>
                                        document.addEventListener('DOMContentLoaded', function () {
                                            const editBtn = document.getElementById('edit-profile-btn');
                                            const cancelBtn = document.getElementById('cancel-edit-btn');
                                            const form = document.getElementById('profile-form');
                                            const formActions = document.getElementById('form-actions');
                                            const inputs = form.querySelectorAll('input:not([readonly])');
                                            const editIcon = document.getElementById('edit-icon');
                                            const editText = document.getElementById('edit-text');

                                            // Photo upload elements
                                            const photoInput = document.getElementById('profile_photo_input');
                                            const triggerBtn = document.getElementById('trigger-photo-upload');
                                            const triggerBtnAlt = document.getElementById('trigger-photo-upload-alt');
                                            const photoPreview = document.getElementById('profile-photo-preview');

                                            const toggleEdit = (active) => {
                                                inputs.forEach(input => {
                                                    if (input !== photoInput) input.disabled = !active;
                                                });
                                                formActions.classList.toggle('hidden', !active);
                                                editBtn.classList.toggle('hidden', active);
                                            };

                                            editBtn.addEventListener('click', () => toggleEdit(true));
                                            cancelBtn.addEventListener('click', () => {
                                                toggleEdit(false);
                                                photoInput.value = ''; // clear selected file on cancel
                                            });

                                            // Photo trigger
                                            const handleTrigger = () => photoInput.click();
                                            triggerBtn.addEventListener('click', handleTrigger);
                                            triggerBtnAlt.addEventListener('click', handleTrigger);

                                            // Photo preview
                                            photoInput.addEventListener('change', function () {
                                                if (this.files && this.files[0]) {
                                                    const reader = new FileReader();
                                                    reader.onload = function (e) {
                                                        photoPreview.style.backgroundImage = `url('${e.target.result}')`;
                                                    }
                                                    reader.readAsDataURL(this.files[0]);

                                                    // Show actions if not already showing
                                                    formActions.classList.remove('hidden');
                                                    editBtn.classList.add('hidden');
                                                }
                                            });
                                        });
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection