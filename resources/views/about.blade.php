@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="w-100 py-4 py-lg-5">
        <div class="container-xl">
            <div class="hero-image-container d-flex flex-column align-items-center justify-content-center text-center p-4 shadow-lg position-relative overflow-hidden rounded-2xl"
                style="min-height: 400px; background-image: linear-gradient(rgba(15, 19, 35, 0.7), rgba(15, 19, 35, 0.8)), url('https://lh3.googleusercontent.com/aida-public/AB6AXuAW9EI5uWxNPlmqHl74bwqj5qE2ddg0SwRNGNJYI1fmaXNLFYaYpHMgys2XIgNUVu0waELv_rr4xHb-9fcEFASehTwcxlw2cdSVMUVf9enDvSIg2bnzLl67OH21KjGw7kzt6AEdubbfBwZq4pamu9YrS_Hzi9qd6-zoha47ehLYORBYuGOQHg2YbxAr7N6WhTTe2bZo8oUC18zHXiIv_0g4BozTUmkYhpTrLmHiC1CpkO1HKIjDCVg71pqZbDSu6Z833CpTlj-lVZE'); background-size: cover; background-position: center;">
                <div class="z-2 position-relative pt-4 max-w-3xl">
                    <h1 class="text-white fw-900 mb-3" style="font-size: clamp(2rem, 5vw, 3.5rem);">Membangun Konektivitas
                        Digital Indonesia</h1>
                    <p class="text-light-50 fs-5 mb-4 mx-auto" style="max-width: 700px; color: #e5e7eb !important;">
                        Sejak 2015, GrosirPerdana telah menjadi tulang punggung bagi ribuan retailer seluler di seluruh
                        nusantara. Kami lebih dari sekadar distributor; kami adalah mitra pertumbuhan Anda.
                    </p>
                    <div class="pt-2">
                        <button class="btn btn-primary btn-lg px-5 fw-bold shadow-lg">Bergabung Sebagai Mitra</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="w-100 py-4 mt-n5 position-relative z-2">
        <div class="container-xl">
            <div class="row g-4 row-cols-2 row-cols-md-4">
                <div class="col">
                    <div class="stats-card p-4 rounded-xl shadow-sm bg-white border d-flex flex-column gap-1">
                        <p class="small fw-semibold text-secondary mb-0">Kartu Terjual</p>
                        <p class="h2 fw-bold text-primary mb-0">1M+</p>
                    </div>
                </div>
                <div class="col">
                    <div class="stats-card p-4 rounded-xl shadow-sm bg-white border d-flex flex-column gap-1">
                        <p class="small fw-semibold text-secondary mb-0">Mitra Retail</p>
                        <p class="h2 fw-bold text-primary mb-0">500+</p>
                    </div>
                </div>
                <div class="col">
                    <div class="stats-card p-4 rounded-xl shadow-sm bg-white border d-flex flex-column gap-1">
                        <p class="small fw-semibold text-secondary mb-0">Pengalaman</p>
                        <p class="h2 fw-bold text-primary mb-0">8 Thn</p>
                    </div>
                </div>
                <div class="col">
                    <div class="stats-card p-4 rounded-xl shadow-sm bg-white border d-flex flex-column gap-1">
                        <p class="small fw-semibold text-secondary mb-0">Provider</p>
                        <p class="h2 fw-bold text-primary mb-0">12+</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section class="w-100 py-5">
        <div class="container-xl">
            <div class="row g-5 align-items-start">
                <div class="col-lg-6">
                    <div class="d-flex flex-column gap-4">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-primary bg-opacity-10 text-primary fw-bold small text-uppercase"
                            style="width: fit-content;">
                            <span class="material-symbols-outlined fs-6">flag</span>
                            Tentang Kami
                        </div>
                        <h2 class="h1 fw-black">Visi & Misi Kami</h2>
                        <p class="text-secondary fs-5">
                            Kami berdedikasi untuk mendukung pertumbuhan bisnis retail telekomunikasi di seluruh pelosok
                            negeri dengan teknologi dan rantai pasok yang efisien.
                        </p>
                        <div class="p-4 bg-white rounded-xl border d-flex gap-3">
                            <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center text-primary"
                                style="width: 56px; height: 56px; min-width: 56px;">
                                <span class="material-symbols-outlined fs-3">lightbulb</span>
                            </div>
                            <div>
                                <h3 class="h5 fw-bold mb-2">Filosofi Kami</h3>
                                <p class="small text-secondary mb-0">
                                    "Konektivitas adalah hak setiap orang." Kami percaya bahwa dengan mempermudah distribusi
                                    kartu perdana dan paket data, kami membantu mempercepat digitalisasi Indonesia.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex flex-column gap-4">
                        <div class="hover-card bg-white p-5 rounded-xl border d-flex gap-4">
                            <div class="shrink-0 size-12 rounded-lg bg-primary d-flex align-items-center justify-content-center text-white p-3 shadow-lg"
                                style="width: 56px; height: 56px;">
                                <span class="material-symbols-outlined">visibility</span>
                            </div>
                            <div>
                                <h3 class="h4 fw-bold">Visi</h3>
                                <p class="text-secondary mb-0">Menjadi distributor digital nomor satu di Indonesia yang
                                    menggerakkan ekonomi mikro melalui pemberdayaan 1 juta mitra retail.</p>
                            </div>
                        </div>
                        <div class="hover-card bg-white p-5 rounded-xl border d-flex gap-4">
                            <div class="shrink-0 size-12 rounded-lg bg-dark d-flex align-items-center justify-content-center text-white p-3 shadow-lg"
                                style="width: 56px; height: 56px;">
                                <span class="material-symbols-outlined">rocket_launch</span>
                            </div>
                            <div>
                                <h3 class="h4 fw-bold">Misi</h3>
                                <ul class="text-secondary mb-0 ps-3">
                                    <li>Menyediakan harga paling kompetitif di pasar.</li>
                                    <li>Membangun sistem logistik yang cepat dan akurat.</li>
                                    <li>Menghadirkan teknologi pemesanan yang mudah digunakan.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="w-100 py-5 bg-white border-top border-bottom">
        <div class="container-xl py-5">
            <div class="text-center mb-5 max-w-2xl mx-auto">
                <h2 class="h1 fw-black mb-3">Kenapa Memilih Kami?</h2>
                <p class="text-secondary fs-5">Keunggulan kompetitif yang kami tawarkan untuk mengakselerasi bisnis retail
                    Anda.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="hover-card border-0 bg-transparent flex-column d-flex gap-3">
                        <div class="rounded-xl overflow-hidden shadow-sm position-relative" style="aspect-ratio: 16/9;">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuB7O8EHxcZnRVwPnIk0H-kOiAV2J5ox7pemYD08LhsG5zXBjCi_aqNYNNCfImSIqCd6NLbGqOqmpEhNT17YfXKO6at16e_RsVBtEyBD9tmI2iBC1CJAZtebHy0EDzo0hWr11Mez48qB-bKusl2RTU4EK5XW3rnRnIxSs_IMfFg07q1gtHXSbHAur3tzwpeLKD45VECLhiEVAHeheySl-HyJzuQhWcxYZpdWgFnbg2nbS4ZVedh5eMryjZPe7hobo2HcX5bHR2gaEfQ"
                                class="w-100 h-100 object-fit-cover" alt="Margin">
                        </div>
                        <div>
                            <h3 class="h5 fw-bold mb-2">Margin Lebih Besar</h3>
                            <p class="small text-secondary mb-0">Dapatkan harga tier distributor pertama. Tanpa perantara
                                tambahan, keuntungan Anda menjadi lebih maksimal.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="hover-card border-0 bg-transparent flex-column d-flex gap-3">
                        <div class="rounded-xl overflow-hidden shadow-sm position-relative" style="aspect-ratio: 16/9;">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBZa80x71zHGzJwwAmT9pLW21HTHYuoGu7ftKp2CZS5vma0dmVuI3zth3miWqgYJtw1RTeVwDkjDh7CH2rZE8n0PDMA89__Favz560HV1Xzka6WuRGRi_TKwLqWOxqeHI4a4d79NewuWgTs6qtQXY1NfkwnHBjA7o-9xJvpvTc7L7dW59lua8KPxNWLNtTD9m5zbx8mYWZrMm-w37MZl6b_Q_CHigURZhebJptqU7Ih_bF6ne7foN-FhCUEQ79qNN0XGTQkaUL0zbg"
                                class="w-100 h-100 object-fit-cover" alt="Stok">
                        </div>
                        <div>
                            <h3 class="h5 fw-bold mb-2">Stok Real-time 24/7</h3>
                            <p class="small text-secondary mb-0">Pantau ketersediaan produk secara langsung. Sistem kami
                                terintegrasi dengan gudang fisik untuk akurasi 100%.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="hover-card border-0 bg-transparent flex-column d-flex gap-3">
                        <div class="rounded-xl overflow-hidden shadow-sm position-relative" style="aspect-ratio: 16/9;">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCD94OPvkzh-iGaQtMnCnliqecwk-mowFPIqOr2zpGz5z-EGCvqDYnghhjiNoBeidROyiUVcMOvmxkCpggp1lGEWvHD-Du2XKbFnJk7Q3VqJDnnEXCKNP_JFcfGNQB83Xa9gEA02VPTmvpRaUgY9FXJ9VAzLNXKD8ewU1yK0wR3RXCLDyH58_Wc2xuRT-Jh0JbOH1PetcqGFRNk8ldOGuyUnNYw6i3p8I7C2doBzVF285Rwlyt1laZGA4vu-kn4tFq9twRCy2E41Rw"
                                class="w-100 h-100 object-fit-cover" alt="Logistik">
                        </div>
                        <div>
                            <h3 class="h5 fw-bold mb-2">Logistik Terintegrasi</h3>
                            <p class="small text-secondary mb-0">Pengiriman di hari yang sama untuk area Jabodetabek dan
                                jaringan ekspedisi prioritas untuk luar pulau.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- History Timeline -->
    <section class="w-100 py-5">
        <div class="container-xl py-5">
            <div class="row g-5">
                <div class="col-lg-4">
                    <h2 class="h1 fw-black mb-4">Perjalanan Kami</h2>
                    <p class="text-secondary fs-5 mb-4">Dari sebuah toko kecil di Roxy Mas hingga menjadi platform B2B
                        nasional.</p>
                    <div class="rounded-xl overflow-hidden shadow-lg d-none d-lg-block"
                        style="aspect-ratio: 4/5; background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBO8jpWEJ6cujmkYtwoaJr-FjhHPt-l4En04BCPI8z_5nNGjAxBbIjiXpJuc7bDBsFMw8MNZYCZYxD_vS9I4QMzSg0PPc1SSRjS5ObPl_MbucBorCSjfw3rGL9Uj7GrktyCchGzCNgQYbIAStmM5e9e-fi1jmDJbcL_RAfLVbuJ0k7sr3KhrztGxx1zcOzQkcTeiWTrYD899w6zUS5tGi4lOyDZnXx5yQDfUJbDWif3GMGs8z5juDqQl3ZKbel8XWqCwhrlCXgjvQM'); background-size: cover; background-position: center;">
                        <div class="w-100 h-100 bg-primary bg-opacity-10"></div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="position-relative ps-5 ms-2">
                        <!-- Vertical line -->
                        <div class="position-absolute start-0 top-0 bottom-0 border-start border-2 border-primary border-opacity-25"
                            style="left: 12px !important;"></div>

                        <!-- Timeline Items -->
                        <div class="d-flex flex-column gap-5">
                            <div class="position-relative">
                                <span class="position-absolute bg-white border border-primary border-3 rounded-circle"
                                    style="left: -53px; top: 10px; width: 44px; height: 44px; z-index: 2; display: flex; align-items: center; justify-content: center; font-weight: bold; color: var(--bs-primary); font-size: 14px;">2015</span>
                                <div class="pt-2 ps-2">
                                    <h3 class="h4 fw-bold mb-2">Awal Mula</h3>
                                    <p class="text-secondary">Didirikan sebagai toko fisik grosir di pusat elektronik
                                        Jakarta dengan 5 karyawan.</p>
                                </div>
                            </div>
                            <div class="position-relative">
                                <span
                                    class="position-absolute bg-white border border-secondary border-opacity-25 border-3 rounded-circle"
                                    style="left: -53px; top: 10px; width: 44px; height: 44px; z-index: 2; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #6c757d; font-size: 14px;">2018</span>
                                <div class="pt-2 ps-2">
                                    <h3 class="h4 fw-bold mb-2">Ekspansi Digital</h3>
                                    <p class="text-secondary">Meluncurkan platform web pertama (v1.0) untuk memudahkan
                                        pemesanan mitra luar kota.</p>
                                </div>
                            </div>
                            <div class="position-relative">
                                <span
                                    class="position-absolute bg-white border border-secondary border-opacity-25 border-3 rounded-circle"
                                    style="left: -53px; top: 10px; width: 44px; height: 44px; z-index: 2; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #6c757d; font-size: 14px;">2021</span>
                                <div class="pt-2 ps-2">
                                    <h3 class="h4 fw-bold mb-2">Gudang Nasional</h3>
                                    <p class="text-secondary">Membuka 3 hub logistik baru di Surabaya, Medan, dan Makassar
                                        untuk mempercepat pengiriman.</p>
                                </div>
                            </div>
                            <div class="position-relative">
                                <span class="position-absolute bg-primary rounded-circle shadow-lg"
                                    style="left: -53px; top: 10px; width: 44px; height: 44px; z-index: 2; display: flex; align-items: center; justify-content: center; color: white;">
                                    <span class="material-symbols-outlined fs-5">flag</span>
                                </span>
                                <div class="pt-2 ps-2">
                                    <h3 class="h4 fw-bold mb-2">Sekarang</h3>
                                    <p class="text-secondary">Melayani lebih dari 500 mitra aktif dan terus berinovasi dalam
                                        teknologi supply chain.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="w-100 py-5 bg-white border-top">
        <div class="container-xl py-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-end mb-5 gap-4">
                <div class="max-w-xl">
                    <h2 class="h1 fw-black mb-3">Tim Kepemimpinan</h2>
                    <p class="text-secondary fs-5">Individu berpengalaman di balik operasional GrosirPerdana.</p>
                </div>
                <a href="#" class="text-primary fw-bold text-decoration-none d-flex align-items-center gap-1">
                    Lihat Lowongan Karir <span class="material-symbols-outlined fs-6">arrow_forward</span>
                </a>
            </div>
            <div class="row g-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="hover-card border-0 bg-transparent flex-column d-flex gap-3">
                        <div class="rounded-xl overflow-hidden shadow-sm" style="aspect-ratio: 4/5;">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCQsI8lJAB-WIGSZsV-yAUqV88AcevVMaZjNea1-VJDaBKCXS1Gyl5xVyeQpNMxE2Mt-iNiglX9cmNUTbpBM9PSsKZ00oltmmQj7dWDn9aXaoYTSw5aNMO06Uu56RENnrZ5_vvvBzqUJI3FoL4Gwdk0WlAgCwm-ENeoSq435olrTNnIjQoZyNITwypdQDvtJZ-J7XoWG1XGipCE983QCdWy8vvff0ky9CVwCbuXqJ7Z0lGZxUw7MuUtuk_EL6oIUtx0mZwlmGw-038"
                                class="w-100 h-100 object-fit-cover grayscale hover-grayscale-off transition-all duration-500"
                                alt="Budi">
                        </div>
                        <div>
                            <h4 class="h6 fw-bold mb-1">Budi Santoso</h4>
                            <p class="small text-primary fw-bold mb-2">Chief Executive Officer</p>
                            <p class="small text-secondary mb-0">15 tahun pengalaman di industri telekomunikasi nasional.
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Add other team members similarly -->
                <div class="col-sm-6 col-lg-3">
                    <div class="hover-card border-0 bg-transparent flex-column d-flex gap-3">
                        <div class="rounded-xl overflow-hidden shadow-sm" style="aspect-ratio: 4/5;">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDSx_C7jkD-MVqy6SVg8HLgHZdK5XtrxqB8NE23PaMliL8kAyy26ddAZb9FIxLXh0T8mWIHVbjw5QQizzxelUpyhFjqhx-7u5R4orDyDHs352861MRpyRvQl8CM1ERPNSX3Wso7MZW2FeZVrdOO-mnLWOdKCNwy_xkxx04p_wmkOGFzhK6gUIyPN3oQkkXVVU2gmfA_3ZSjOrLOUSRczjzQHNOTgF8i8xu4KSHofU3OLv-hEkpb407BIzH-Qov5KmVcem1oIFmaV-Y"
                                class="w-100 h-100 object-fit-cover grayscale hover-grayscale-off transition-all duration-500"
                                alt="Sarah">
                        </div>
                        <div>
                            <h4 class="h6 fw-bold mb-1">Sarah Wijaya</h4>
                            <p class="small text-primary fw-bold mb-2">Chief Operating Officer</p>
                            <p class="small text-secondary mb-0">Ahli logistik dan manajemen rantai pasok modern.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="hover-card border-0 bg-transparent flex-column d-flex gap-3">
                        <div class="rounded-xl overflow-hidden shadow-sm" style="aspect-ratio: 4/5;">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuA274R5xZb8tq1csHCIJNz4ukmlAbyNghhbX5eKinePp_pVGEFR1pXb4356RiqM5LH9dESyrDPUE3v5alapuKKyjiZveDX2ZIyZpfC0IZ1qBEgyWFn6YePMOWvFsWjd_nHM2EYEHu-3S3JCI4EdXm5luJhOjpct0tDdMIHLmNBIvmU8iLcz4Uf7LT1bOagH1O1zSeuLM6G3UfJKpSOnphjAiBB4TOyF-sTqh24PCBCQFdSvANXyJbvSfW4fwWDoKGCNpuFJpHxtUAU"
                                class="w-100 h-100 object-fit-cover grayscale hover-grayscale-off transition-all duration-500"
                                alt="Andi">
                        </div>
                        <div>
                            <h4 class="h6 fw-bold mb-1">Andi Pratama</h4>
                            <p class="small text-primary fw-bold mb-2">Head of Sales</p>
                            <p class="small text-secondary mb-0">Berdedikasi membangun hubungan jangka panjang dengan mitra.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="hover-card border-0 bg-transparent flex-column d-flex gap-3">
                        <div class="rounded-xl overflow-hidden shadow-sm" style="aspect-ratio: 4/5;">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCNxUKGUfQ0PNnX4IrXz3_kJR9_tgJfXiaD1CwXRO2iJ8csU3QzNbOvzmFybGU6CSYlmm9V0VDvq0qe2koQsURBBzPACYJVVeVbizihUpFrjk7sEkWe2Yftrbk9dxJkqmdb0RaySJVlQcAIbYThV0USR60NzWzkFnNAzYM8jKFUqMp0xutaOZ5nuVHYPM3GcFUApDKVog-6MaiwuGrPp8xY_5QmHiEQGxEHfjONsFy140sd0hTjCsHlFKmNGkm7T9f14IERAYYloJQ"
                                class="w-100 h-100 object-fit-cover grayscale hover-grayscale-off transition-all duration-500"
                                alt="Linda">
                        </div>
                        <div>
                            <h4 class="h6 fw-bold mb-1">Linda Kusuma</h4>
                            <p class="small text-primary fw-bold mb-2">Tech Lead</p>
                            <p class="small text-secondary mb-0">Arsitek sistem di balik platform digital GrosirPerdana.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Banner -->
    <section class="w-100 py-5">
        <div class="container-xl">
            <div
                class="bg-primary rounded-2xl p-4 p-md-5 d-flex flex-column flex-md-row align-items-center justify-content-between gap-4 shadow-2xl position-relative overflow-hidden">
                <div class="z-2 position-relative text-center text-md-start">
                    <h2 class="h2 fw-black text-white mb-2">Siap Kembangkan Bisnis Konter Anda?</h2>
                    <p class="text-light-50 fs-5 mb-0" style="color: rgba(255,255,255,0.8) !important;">Bergabung dengan
                        ribuan mitra sukses lainnya dan nikmati harga modal terbaik hari ini.</p>
                </div>
                <div class="z-2 position-relative">
                    <button class="btn btn-white btn-lg px-5 fw-bold shadow-lg text-primary">Daftar Mitra Gratis</button>
                </div>
            </div>
        </div>
    </section>
@endsection

<style>
    .fw-black {
        font-weight: 900 !important;
    }

    .fw-900 {
        font-weight: 900 !important;
    }

    .hover-grayscale-off:hover {
        filter: grayscale(0) !important;
    }
</style>