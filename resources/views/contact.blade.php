@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="w-100 py-4 py-lg-5">
        <div class="container-xl">
            <div class="hero-image-container d-flex flex-column align-items-center justify-content-center text-center p-4 shadow-lg position-relative overflow-hidden rounded-2xl"
                style="min-height: 400px; background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.7)), url('https://lh3.googleusercontent.com/aida-public/AB6AXuDaD0IjciLvSfREUhrOgVOsTK31_shIhJIwBMAK07JSFNYVXSBni8WykSVWYbe3ZihATOyjlPR8AU5Daxu8YHlBGfrrn-4dNgNfoR1daanTfu8cXVJ_Rh9o8anC0330Ada-DhuMqHcY_6FPdXQOuxphuaHW5Mf8CUHpJUFp4UKwjs_1rXSvOWAPsKgbYqZLeX3IHY_WDr89If5wQ91PSs7hxE2KlMQ3BsVxRQG7ky1jQcbAS-aOMcxOw2NrO-TcEtQ-O5bCBaxq7Lg'); background-size: cover; background-position: center;">
                <div class="z-2 position-relative pt-4">
                    <h1 class="text-white fw-900 mb-3" style="font-size: clamp(2rem, 5vw, 3.5rem);">Hubungi Kami</h1>
                    <p class="text-light-50 fs-5 mb-4 mx-auto" style="max-width: 700px; color: #e5e7eb !important;">
                        Mitra terpercaya untuk grosir kartu perdana Anda. Siap melayani kebutuhan stok konter Anda dengan
                        harga terbaik.
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="https://wa.me/6281234567890" target="_blank"
                            class="btn btn-primary btn-lg px-4 fw-bold shadow-sm d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined">chat</span>
                            Chat via WhatsApp
                        </a>
                        <button
                            class="btn btn-light-transparent btn-lg px-4 fw-bold shadow-sm d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined">help</span>
                            Lihat FAQ
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="w-100 py-5 bg-white">
        <div class="container-xl">
            <div class="row g-5">
                <!-- Left Column: Contact Information -->
                <div class="col-lg-5">
                    <div class="d-flex flex-column gap-4">
                        <div>
                            <h2 class="h3 fw-bold mb-2">Saluran Komunikasi</h2>
                            <p class="text-secondary">Pilih cara yang paling nyaman untuk terhubung dengan tim kami.</p>
                        </div>

                        <!-- Info Cards -->
                        <div class="flex-column d-flex gap-3">
                            <div class="hover-card bg-white p-4 rounded-xl d-flex gap-3">
                                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center text-primary"
                                    style="width: 48px; height: 48px; min-width: 48px;">
                                    <span class="material-symbols-outlined">location_on</span>
                                </div>
                                <div>
                                    <h4 class="h6 fw-bold mb-1">Kantor & Gudang</h4>
                                    <p class="small text-secondary mb-0">Ruko ITC Roxy Mas Blok D1<br>Jakarta Pusat, DKI
                                        Jakarta 10150</p>
                                </div>
                            </div>

                            <div class="hover-card bg-white p-4 rounded-xl d-flex gap-3">
                                <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center text-success"
                                    style="width: 48px; height: 48px; min-width: 48px;">
                                    <span class="material-symbols-outlined">call</span>
                                </div>
                                <div>
                                    <h4 class="h6 fw-bold mb-1">WhatsApp Bisnis</h4>
                                    <p class="small text-secondary mb-1">Fast Response (09:00 - 17:00)</p>
                                    <p class="text-success fw-bold mb-0">+62 812-3456-7890</p>
                                </div>
                            </div>

                            <div class="hover-card bg-white p-4 rounded-xl d-flex gap-3">
                                <div class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center text-warning"
                                    style="width: 48px; height: 48px; min-width: 48px;">
                                    <span class="material-symbols-outlined">mail</span>
                                </div>
                                <div>
                                    <h4 class="h6 fw-bold mb-1">Email Penjualan</h4>
                                    <p class="small text-secondary mb-1">Untuk penawaran korporat</p>
                                    <p class="fw-bold mb-0">sales@grosirperdana.com</p>
                                </div>
                            </div>
                        </div>

                        <!-- Map Placeholder -->
                        <div class="w-100 rounded-xl overflow-hidden shadow-sm position-relative group border"
                            style="height: 240px;">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBeORWYnoOaKBXdoC-9vjiBdNYlT_726dMfsIFlBWx73t-EB4ILxCICKx-2arvw4hy7MfobM500IxkILERMuTjG0OZqryMT3qCbAvn5KB2t6BljIuny7TV7x8cssTdIoVSzyzLq3lfvLaj4nMq1c41KAlpejJ7gxe_821wEQHeyOedjtn1ZAcI2HX0M_lMTSCsko6INcUt1c8m2enHI9k9PcO8umB87oykjmEtVfXRecYQccHWKGY30s9Ik13-YL6iNHmn7bpLsZNg"
                                class="w-100 h-100 object-fit-cover transition-all" style="filter: grayscale(0.2);"
                                alt="Map">
                            <div class="position-absolute top-50 start-50 translate-middle">
                                <a href="https://maps.google.com" target="_blank"
                                    class="btn btn-white shadow-lg rounded-pill fw-bold px-4 d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined fs-6 text-primary">open_in_new</span>
                                    Buka di Google Maps
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Contact Form -->
                <div class="col-lg-7">
                    <div class="p-4 p-md-5 rounded-2xl shadow-lg border h-100 bg-light-subtle">
                        <h3 class="h4 fw-bold mb-4">Kirim Pesan</h3>
                        <form action="#" method="POST" class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nama Lengkap</label>
                                <input type="text" class="form-control form-control-lg fs-6 rounded-3"
                                    placeholder="Masukkan nama Anda">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nama Toko / Konter</label>
                                <input type="text" class="form-control form-control-lg fs-6 rounded-3"
                                    placeholder="Nama toko Anda">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nomor WhatsApp</label>
                                <input type="tel" class="form-control form-control-lg fs-6 rounded-3"
                                    placeholder="Contoh: 0812...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Subjek</label>
                                <select class="form-select form-select-lg fs-6 rounded-3">
                                    <option>Pemesanan Grosir</option>
                                    <option>Informasi Stok</option>
                                    <option>Keluhan Pelanggan</option>
                                    <option>Kerjasama Lainnya</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Pesan Anda</label>
                                <textarea class="form-control form-control-lg fs-6 rounded-3" rows="5"
                                    placeholder="Tuliskan detail pertanyaan atau pesanan Anda..."></textarea>
                            </div>
                            <div
                                class="col-12 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 pt-2">
                                <p class="small text-secondary fst-italic mb-0">
                                    * Kami akan membalas pesan Anda dalam waktu 1x24 jam kerja.
                                </p>
                                <button type="submit"
                                    class="btn btn-primary btn-lg px-5 fw-bold d-flex align-items-center justify-content-center gap-2">
                                    Kirim Pesan
                                    <span class="material-symbols-outlined fs-6">send</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection