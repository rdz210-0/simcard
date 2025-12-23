@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="w-100 hero-section py-4 py-lg-5 border-bottom">
        <div class="container-xl">
            <div class="hero-image-container group">
                <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDol0U5iJ79pB4Ov9o6iflGJsGzsYGN29LEarmhuhTYtBRyZgKBkt69eG-ixU4tbUtty_VdOeqt4oyKiSOoxPxsKSWXVSb5vcsZV-sV5lCk30jPs4E2HDLMz0WSf9QmejXMYYz8NjBUAio5X92IKNUdAPbVDVXfy6ZUMJZbHrlZ-0meerPF22wtNKzLDj21wiYe6zXTKya4LXjuvdCKd5BPf5KndIduL-hJhrKnafKp-6-WS_tmfz7opgzDN-scCrqcEfAGCWT33Yg"
                    alt="Warehouse Stock" class="w-100 h-100 object-fit-cover" style="transform: scale(1.05);">
                <div class="position-absolute top-0 start-0 w-100 h-100 hero-overlay"></div>

                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center px-4 px-lg-5">
                    <div class="d-flex flex-column gap-4" style="max-width: 700px;">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-primary text-white text-uppercase fw-bold shadow"
                            style="font-size: 0.75rem; letter-spacing: 0.05em; width: fit-content; --bs-bg-opacity: 0.9;">
                            <span class="rounded-circle bg-success" style="width: 8px; height: 8px;"></span>
                            B2B Wholesale Platform
                        </div>
                        <h1 class="text-white fw-bolder lh-1" style="font-size: clamp(2.5rem, 5vw, 3.75rem);">
                            Distributor Kartu Perdana Terpercaya
                        </h1>
                        <p class="text-light fs-5 lh-base" style="max-width: 540px; color: #e5e7eb !important;">
                            Pusat grosir kartu perdana dan voucher data terlengkap. Mitra resmi operator seluler Indonesia
                            dengan harga termurah untuk reseller.
                        </p>
                        <div class="d-flex flex-wrap gap-3 mt-2">
                            <a href="/catalog"
                                class="btn btn-primary btn-lg px-4 fw-bold shadow hover-translate text-decoration-none">
                                Lihat Katalog
                            </a>
                            <button class="btn btn-light-transparent btn-lg px-4 fw-bold shadow">
                                Hubungi Kami
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Carousel Controls (Static for visual) -->
                <button
                    class="position-absolute start-0 top-50 translate-middle-y btn btn-light-transparent rounded-circle d-flex align-items-center justify-content-center ms-3"
                    style="width: 48px; height: 48px;">
                    <span class="material-symbols-outlined fs-2">chevron_left</span>
                </button>
                <button
                    class="position-absolute end-0 top-50 translate-middle-y btn btn-light-transparent rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 48px; height: 48px;">
                    <span class="material-symbols-outlined fs-2">chevron_right</span>
                </button>

                <!-- Indicators -->
                <div class="position-absolute bottom-0 start-50 translate-middle-x d-flex gap-2 mb-4 z-2">
                    <button class="rounded-pill bg-primary border-0" style="width: 40px; height: 10px;"></button>
                    <button class="rounded-circle bg-white opacity-50 border-0" style="width: 10px; height: 10px;"></button>
                    <button class="rounded-circle bg-white opacity-50 border-0" style="width: 10px; height: 10px;"></button>
                    <button class="rounded-circle bg-white opacity-50 border-0" style="width: 10px; height: 10px;"></button>
                </div>

            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="w-100 py-4 bg-white border-bottom">
        <div class="container-xl">
            <div class="row g-3 row-cols-2 row-cols-md-4">
                <div class="col">
                    <div class="stats-card p-3 rounded-xl d-flex flex-column gap-1">
                        <div class="d-flex align-items-center gap-2 text-primary mb-1">
                            <span class="material-symbols-outlined">location_on</span>
                            <span class="fw-semibold small">Coverage</span>
                        </div>
                        <p class="h3 fw-bold mb-0">50+ Cities</p>
                        <p class="small text-secondary mb-0" style="color: #6b7280 !important;">Across Indonesia</p>
                    </div>
                </div>
                <div class="col">
                    <div class="stats-card p-3 rounded-xl d-flex flex-column gap-1">
                        <div class="d-flex align-items-center gap-2 text-primary mb-1">
                            <span class="material-symbols-outlined">inventory_2</span>
                            <span class="fw-semibold small">Volume</span>
                        </div>
                        <p class="h3 fw-bold mb-0">1M+ Sold</p>
                        <p class="small text-secondary mb-0" style="color: #6b7280 !important;">SIM Cards Annually</p>
                    </div>
                </div>
                <div class="col">
                    <div class="stats-card p-3 rounded-xl d-flex flex-column gap-1">
                        <div class="d-flex align-items-center gap-2 text-primary mb-1">
                            <span class="material-symbols-outlined">verified</span>
                            <span class="fw-semibold small">Quality</span>
                        </div>
                        <p class="h3 fw-bold mb-0">&lt;0.1%</p>
                        <p class="small text-secondary mb-0" style="color: #6b7280 !important;">Defect Rate</p>
                    </div>
                </div>
                <div class="col">
                    <div class="stats-card p-3 rounded-xl d-flex flex-column gap-1">
                        <div class="d-flex align-items-center gap-2 text-primary mb-1">
                            <span class="material-symbols-outlined">handshake</span>
                            <span class="fw-semibold small">Network</span>
                        </div>
                        <p class="h3 fw-bold mb-0">200+</p>
                        <p class="small text-secondary mb-0" style="color: #6b7280 !important;">Active Resellers</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="w-100 py-5">
        <div class="container-xl d-flex flex-column gap-4">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3">
                <div>
                    <h2 class="h3 fw-bold mb-2">Browse Categories</h2>
                    <p class="text-secondary mb-0">Select a product type to see available bulk options.</p>
                </div>
                <a href="#" class="text-primary fw-semibold text-decoration-none d-flex align-items-center gap-1 small">
                    View All Categories <span class="material-symbols-outlined fs-6">arrow_forward</span>
                </a>
            </div>

            <div class="row g-3 row-cols-2 row-cols-md-4">
                <!-- Category 1 -->
                <div class="col">
                    <a href="#" class="text-decoration-none">
                        <div class="hover-card bg-white rounded-xl p-4 h-100 d-flex flex-column gap-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center text-primary"
                                style="width: 48px; height: 48px; background-color: #eff6ff;">
                                <span class="material-symbols-outlined">wifi</span>
                            </div>
                            <div>
                                <h3 class="h6 fw-bold text-dark mb-1">Unlimited Data</h3>
                                <p class="small text-secondary mb-0" style="color: #6b7280 !important;">High-ARPU products
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Category 2 -->
                <div class="col">
                    <a href="#" class="text-decoration-none">
                        <div class="hover-card bg-white rounded-xl p-4 h-100 d-flex flex-column gap-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center"
                                style="width: 48px; height: 48px; background-color: #fff7ed; color: #ea580c;">
                                <span class="material-symbols-outlined">flight</span>
                            </div>
                            <div>
                                <h3 class="h6 fw-bold text-dark mb-1">Tourist SIMs</h3>
                                <p class="small text-secondary mb-0" style="color: #6b7280 !important;">Short-term validity
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Category 3 -->
                <div class="col">
                    <a href="#" class="text-decoration-none">
                        <div class="hover-card bg-white rounded-xl p-4 h-100 d-flex flex-column gap-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center"
                                style="width: 48px; height: 48px; background-color: #faf5ff; color: #9333ea;">
                                <span class="material-symbols-outlined">sim_card</span>
                            </div>
                            <div>
                                <h3 class="h6 fw-bold text-dark mb-1">Starter Packs</h3>
                                <p class="small text-secondary mb-0" style="color: #6b7280 !important;">Perdana regular</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Category 4 -->
                <div class="col">
                    <a href="#" class="text-decoration-none">
                        <div class="hover-card bg-white rounded-xl p-4 h-100 d-flex flex-column gap-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center"
                                style="width: 48px; height: 48px; background-color: #f0fdf4; color: #16a34a;">
                                <span class="material-symbols-outlined">payments</span>
                            </div>
                            <div>
                                <h3 class="h6 fw-bold text-dark mb-1">Top-Up Vouchers</h3>
                                <p class="small text-secondary mb-0" style="color: #6b7280 !important;">Physical & Digital
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Deals Section -->
    <section class="w-100 py-5 bg-white">
        <div class="container-xl d-flex flex-column gap-4">
            <div class="d-flex align-items-center justify-content-between">
                <h2 class="h3 fw-bold mb-0">Top Wholesale Deals</h2>
                <div class="d-none d-md-flex p-1 rounded-3" style="background-color: var(--background-light);">
                    <button class="btn btn-sm bg-white shadow-sm fw-medium text-dark px-3">All</button>
                    <button class="btn btn-sm text-secondary fw-medium px-3">Telkomsel</button>
                    <button class="btn btn-sm text-secondary fw-medium px-3">Indosat</button>
                    <button class="btn btn-sm text-secondary fw-medium px-3">XL</button>
                </div>
            </div>

            <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-lg-4">
                <!-- Product 1 -->
                <div class="col">
                    <div class="product-card rounded-xl overflow-hidden d-flex flex-column h-100">
                        <div class="position-relative bg-white p-4 d-flex align-items-center justify-content-center"
                            style="aspect-ratio: 16/10;">
                            <span
                                class="position-absolute top-0 start-0 m-3 badge bg-danger-subtle text-danger rounded-1 text-uppercase fw-bold"
                                style="font-size: 10px;">Hot Deal</span>
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuAA7viOrXNUhbbal_k6xxRHCPSkeWZDIGg29CwzWQ14oOX_hEwyRCBrw7pFCsz9Sh2X3JDcnXzcbtZF6AlpGBkQ5TeAgI3m3IyQYKexhzN6Ie-0v_p_V6wY1bRXRiMKTe1cQQiFehy3Rk7tHqsRckA-b2X7AR0mZo_D0wRnmy7DyV2XYC9b490OAmj_05izoxGnHu3K7qyvMi96-DpuuOQfHt-5mCl8zcOtw10yRxa-ejQWbzLAglJo7hO7RKZsEKruhVXdmaG5mtA"
                                class="img-fluid" alt="Telkomsel">
                        </div>
                        <div class="p-3 d-flex flex-column flex-fill gap-3">
                            <div>
                                <div class="small fw-semibold text-secondary mb-1" style="color: #9ca3af !important;">DATA
                                    PACKAGE</div>
                                <h3 class="h5 fw-bold text-dark lh-sm">Telkomsel 15GB Internet Sakti</h3>
                            </div>
                            <div class="mt-auto d-flex flex-column gap-2 border-top border-dashed pt-3"
                                style="border-color: #d1d5db !important;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-secondary" style="color: #6b7280 !important;">Unit Price</span>
                                    <span class="fw-bold">Rp 45.000</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-secondary" style="color: #6b7280 !important;">MOQ</span>
                                    <span class="badge bg-light text-dark fw-medium border">1 Box (50pcs)</span>
                                </div>
                            </div>
                            <button class="btn btn-primary fw-semibold w-100">Add to Quote</button>
                        </div>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="col">
                    <div class="product-card rounded-xl overflow-hidden d-flex flex-column h-100">
                        <div class="position-relative bg-white p-4 d-flex align-items-center justify-content-center"
                            style="aspect-ratio: 16/10;">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBMuPMdxsWI4ROBaWtfuTVA7mZj8PPY06azJInZZHR03P-6q66ZclCg1uVm3r_pHeK-DCk7iKeMzgNgcjNce_VNk4GJiqFdtxUMyWLvyRkws_q9FPyuMhvb05jnEJvOmNTNoQ4n9CZermIIzlzX0s_f8NLJ-Sxj0nux8zoHgv2UtzL-_DNxelJXmCqNiAGRtCVypDktHKJN7_9ntRdCtyJJn75lYtWS6vMEW3PNPHeB9jMxdjBIV3Fq-AIDbsgn5E4DuTSMiCV2A9M"
                                class="img-fluid" alt="Indosat">
                        </div>
                        <div class="p-3 d-flex flex-column flex-fill gap-3">
                            <div>
                                <div class="small fw-semibold text-secondary mb-1" style="color: #9ca3af !important;">
                                    STARTER PACK</div>
                                <h3 class="h5 fw-bold text-dark lh-sm">Indosat Freedom Internet 8GB</h3>
                            </div>
                            <div class="mt-auto d-flex flex-column gap-2 border-top border-dashed pt-3"
                                style="border-color: #d1d5db !important;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-secondary" style="color: #6b7280 !important;">Unit Price</span>
                                    <span class="fw-bold">Rp 32.500</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-secondary" style="color: #6b7280 !important;">MOQ</span>
                                    <span class="badge bg-light text-dark fw-medium border">1 Box (25pcs)</span>
                                </div>
                            </div>
                            <button class="btn btn-outline-primary fw-semibold w-100">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="col">
                    <div class="product-card rounded-xl overflow-hidden d-flex flex-column h-100">
                        <div class="position-relative bg-white p-4 d-flex align-items-center justify-content-center"
                            style="aspect-ratio: 16/10;">
                            <span
                                class="position-absolute top-0 start-0 m-3 badge bg-success-subtle text-success rounded-1 text-uppercase fw-bold"
                                style="font-size: 10px;">In Stock</span>
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDSrFu-G9gzBIn1uWQmN0J62xYz-agkAcCep97ZcQ0krdLMywnZPQR8khDb4D6bv3rTA5sHQpVEQlM-33RLMetaOgZTyl0PjiZcCIsyp_YbsaqVfQKtiCQVSsCaoWdvO8_41nNI3pBovxHdoKLoHOWlHLFT3_PNS9YJjBvs7BdsY_fwj2fbMYUigWceI76rcoL3LHas2s-8g7dnoDhMPlGjrcJnoTl_J-3l25gnVsquxHjJ-ypUAUDpNpXyWF293WnkgoR8kZkbqXw"
                                class="img-fluid" alt="XL">
                        </div>
                        <div class="p-3 d-flex flex-column flex-fill gap-3">
                            <div>
                                <div class="small fw-semibold text-secondary mb-1" style="color: #9ca3af !important;">DATA
                                    VOUCHER</div>
                                <h3 class="h5 fw-bold text-dark lh-sm">XL Xtra Combo Flex M</h3>
                            </div>
                            <div class="mt-auto d-flex flex-column gap-2 border-top border-dashed pt-3"
                                style="border-color: #d1d5db !important;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-secondary" style="color: #6b7280 !important;">Unit Price</span>
                                    <span class="fw-bold">Rp 38.000</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-secondary" style="color: #6b7280 !important;">MOQ</span>
                                    <span class="badge bg-light text-dark fw-medium border">Lot (100pcs)</span>
                                </div>
                            </div>
                            <button class="btn btn-outline-primary fw-semibold w-100">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="col">
                    <div class="product-card rounded-xl overflow-hidden d-flex flex-column h-100">
                        <div class="position-relative bg-white p-4 d-flex align-items-center justify-content-center"
                            style="aspect-ratio: 16/10;">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuAcC4LmaV6YNfiWuuhQeW41xe6pJJlQRGEeh3j9NBxlKnMsUvH-EtDuFnlNmIvevH3y2qWvFfpcPut2syZUHLIk23T_ArvRXFs2GeAssR4n1yKcFuLTqlELkeofJNaQZqsl4WhRh9TCtXPMadskf8WThOog6np6e-ZMgb_RO5kKg3d9VqcoEvggc3AOaw--oey4Go4iVBixnJbEI-2OYdpxdbJv6X0Sao_HQ85xTpDQYdIKwthWw4NqazXEAicUexG1KyByDHw7IdY"
                                class="img-fluid" alt="Smartfren">
                        </div>
                        <div class="p-3 d-flex flex-column flex-fill gap-3">
                            <div>
                                <div class="small fw-semibold text-secondary mb-1" style="color: #9ca3af !important;">
                                    UNLIMITED</div>
                                <h3 class="h5 fw-bold text-dark lh-sm">Smartfren Unlimited Nonstop</h3>
                            </div>
                            <div class="mt-auto d-flex flex-column gap-2 border-top border-dashed pt-3"
                                style="border-color: #d1d5db !important;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-secondary" style="color: #6b7280 !important;">Unit Price</span>
                                    <span class="fw-bold">Rp 28.000</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-secondary" style="color: #6b7280 !important;">MOQ</span>
                                    <span class="badge bg-light text-dark fw-medium border">1 Box (50pcs)</span>
                                </div>
                            </div>
                            <button class="btn btn-outline-primary fw-semibold w-100">Add to Cart</button>
                        </div>
                    </div>
                </div>

            </div>

            <div class="d-flex justify-content-center mt-3">
                <button class="btn btn-light border px-4 py-2 fw-semibold">View All Products</button>
            </div>
        </div>
    </section>

    <!-- Partners Section -->
    <section class="w-100 py-5 border-top" style="background-color: #fbfbfc;">
        <div class="container-xl">
            <h2 class="h5 fw-bold text-center mb-4">Official Distributor Partners</h2>
            <div
                class="d-flex overflow-auto hide-scrollbar pb-3 px-3 mx-lg-0 justify-content-start justify-content-lg-center gap-5">

                <div class="d-flex flex-column align-items-center gap-2"
                    style="min-width: 100px; opacity: 0.6; transition: opacity 0.3s;" onmouseover="this.style.opacity='1'"
                    onmouseout="this.style.opacity='0.6'">
                    <div class="bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center p-3"
                        style="width: 80px; height: 80px;">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBRKCDqbQpj0WjjslNi5pSPbUY5LMuldbUba5qd0p_IuQ3LNaHmWqiEZqbL_hP2W2W0-3xzLX_-JOKH1GruA6OmbbxQVr6cNn82C1ox5tmC78H0wNz4KMF05zpR-r9QBr372RtxK71s5125E_b46m0NQQxGdjOvfiR4ZbJhpsnTaHxRlL_oSmAfdeG2woGjV_ZoJyUnR_Byxa65vxzZPHr2225FCkmrwiefnxnGX5LYUsixW9Y8fjqjOv1m7EN-IibIzXBQseZoVjM"
                            class="w-100" alt="Telkomsel">
                    </div>
                    <span class="small fw-medium text-secondary">Telkomsel</span>
                </div>

                <div class="d-flex flex-column align-items-center gap-2"
                    style="min-width: 100px; opacity: 0.6; transition: opacity 0.3s;" onmouseover="this.style.opacity='1'"
                    onmouseout="this.style.opacity='0.6'">
                    <div class="bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center p-3"
                        style="width: 80px; height: 80px;">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuC7kQiFOZf6Vi9rb7bOzQJE28pHlziPP74JmCLW80tsqet9kO0ebMnCxxNO4HRc9JNGO8wHleI30FQ2YWLJAfBi7tcHgpt_L-FqDymhV65rgh4FQZvngcJeNYn93aPhuDGl5i2BspsuXrlY14_4z949pWNAGqZV4pBGDcsDOgGyGa1euEJQgZWJDW2Q0RkPv4FVmr6vm0BAdWWEhTTkBQhMvbC9-1mc3W6X4wvKg4eQKYLjP_XBF1ebvSAp0_LDX09Q-buAcYQUHlc"
                            class="w-100" alt="Indosat">
                    </div>
                    <span class="small fw-medium text-secondary">Indosat</span>
                </div>

                <div class="d-flex flex-column align-items-center gap-2"
                    style="min-width: 100px; opacity: 0.6; transition: opacity 0.3s;" onmouseover="this.style.opacity='1'"
                    onmouseout="this.style.opacity='0.6'">
                    <div class="bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center p-3"
                        style="width: 80px; height: 80px;">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuAPe7LTuHWTIra6zUhIqXpVr1vuv1w9lYSozUUj-WvkMlkiKG0BhN7TJmaMZSXXylsEFkMaogCkGortVJSi1mIYP8bHsaCHqRpeLlZtM4emjWKXE02vIteE6-FRtEDSMpzZpunoaqsG2dWgySNO68RavbMELs_mYGK0RMBQAmRdxI-gFKyWkid7IGjp51BIg0N_wQHNaYFqDhglP9ic2dw2DIUO2colrUMqOUzPz2sVfA0wX85AefKu937mA0IS80m5vtyacJ41xKk"
                            class="w-100" alt="XL">
                    </div>
                    <span class="small fw-medium text-secondary">XL Axiata</span>
                </div>

                <div class="d-flex flex-column align-items-center gap-2"
                    style="min-width: 100px; opacity: 0.6; transition: opacity 0.3s;" onmouseover="this.style.opacity='1'"
                    onmouseout="this.style.opacity='0.6'">
                    <div class="bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center p-3"
                        style="width: 80px; height: 80px;">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDUSIbmQP3e2iBr6qGKRsIukko4aTRh-JshbNZ7oeQ8_evNF_kFg-tOa36OdaSXQRNfotQvjOdAvTnwrWnHx8IlYvfvHwuxuq_sQYtVF5j1YZ0n4qZ1OJM-aE7vWXGn7hgHBpGQWCIEUGKdtZXEphU1KGTfsIgnYFpodKPeN2L7g0lU9LvsACjSTMgl-jGEa6g2o0s6y3CsoH91F6zB0-pZ6uLb854HrelsKSm5B0X5RGKaxiE-bcUv0HvtIMKl3pUN6RVnCd4GVUI"
                            class="w-100" alt="Tri">
                    </div>
                    <span class="small fw-medium text-secondary">Tri</span>
                </div>

                <div class="d-flex flex-column align-items-center gap-2"
                    style="min-width: 100px; opacity: 0.6; transition: opacity 0.3s;" onmouseover="this.style.opacity='1'"
                    onmouseout="this.style.opacity='0.6'">
                    <div class="bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center p-3"
                        style="width: 80px; height: 80px;">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuAzWejXD2V_-HtggyfoO3MmSnUB_GwUquQNokSKta4BLuYf8GUhPHFaiNAaEzYyjIQrTsHE7Wn8g7e6G5eN1VX_mAvMlTCpR-odOdY4ldb_nWwF4nPlUReDaUgB-oQt2PzMrNplKt2nQW2dde-SKpdNq58HYPRsEI9eAZXByZcLDLuApfX-mwDUA2Mixlz3pv7pjh9jzNJZb10OQBNK-XUkbFKv8frF76pPkhigGqz2tB5N1_YyxAyVAHh1l2WZEcQ5E96WPUuDi5Y"
                            class="w-100" alt="Smartfren">
                    </div>
                    <span class="small fw-medium text-secondary">Smartfren</span>
                </div>
                <div class="d-flex flex-column align-items-center gap-2"
                    style="min-width: 100px; opacity: 0.6; transition: opacity 0.3s;" onmouseover="this.style.opacity='1'"
                    onmouseout="this.style.opacity='0.6'">
                    <div class="bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center p-3"
                        style="width: 80px; height: 80px;">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuByNlgVxJMunecuNLaWmK37pVt0PnOLiwXlsR3cm_F0uKS9ucJ7wWEEljBPenkfMULiQSf7wsUt21ge-xNL_Fu55pNLTw_P6QjX1ugYOOWWjT_lleXJUrZtBXEbN8TiM_q69ZRCY4vZq5ijQkaEjibEQKc2HdDKNtt3ZPWmSMWnVqIpoBf4BcevhCcI3Pe1MntD3BDjYWWCGRpiZ6iwRH_fWZO52CYv9Q04nmICZ0EayBVi5ux6QvVOXxIgh_7W68fXtcijVh9auc8"
                            class="w-100" alt="Axis">
                    </div>
                    <span class="small fw-medium text-secondary">Axis</span>
                </div>

            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="w-100 py-5 bg-primary text-white">
        <div class="container-xl text-center" style="max-width: 960px;">
            <span class="material-symbols-outlined mb-4 opacity-75" style="font-size: 2.5rem;">format_quote</span>
            <h3 class="h3 fw-medium lh-base mb-4">
                "Since switching to SimGrosir, our counter's margin has increased by 15%. Their bulk pricing is transparent
                and delivery is always on time. A true B2B partner."
            </h3>
            <div class="d-flex flex-column align-items-center">
                <div class="rounded-circle overflow-hidden mb-3"
                    style="width: 48px; height: 48px; background-color: rgba(255,255,255,0.2);">
                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDpR45BoyTIDIXkswpfZojHlKw0Nol6GLHiRr5jyGJAL_aeXdZhvNPLlj7LvA5zJ57DnbWFo9LPxx9TkdMblXwrTlraf7M0Iorma8lenjpjW3QA-Lp6QmefRiwrJ2jRUWOVXoM5OUQsO4Cz11IvPcCACmCrw_sIVDIP8zVBKo2iubJXe8jC5mWZ0FizJoOs2Ljd2qqCgNKZ9pOHXrb1hghzQ301qHO4uhBy_tgcaaXDxIw3ykL_KM35KWV04pOXQ6LQxGR5_hlTe1A"
                        alt="Budi" class="w-100 h-100 object-fit-cover">
                </div>
                <p class="fw-bold fs-5 mb-0">Budi Santoso</p>
                <p class="small text-white-50">Owner, Budi Cell Jakarta</p>
            </div>
        </div>
    </section>
@endsection