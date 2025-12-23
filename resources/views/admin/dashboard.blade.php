@extends('layouts.admin')

@section('page-title', 'Dashboard Overview')

@section('content')
    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <!-- Revenue -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon primary">
                        <span class="material-symbols-outlined">payments</span>
                    </div>
                    <span class="badge-trend up">+12.5%</span>
                </div>
                <p class="text-secondary small mb-1">Total Pendapatan</p>
                <h3 class="h4 fw-bold mb-0">Rp 125.000.000</h3>
            </div>
        </div>

        <!-- Orders -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon blue">
                        <span class="material-symbols-outlined">shopping_bag</span>
                    </div>
                    <span class="badge-trend up">+5.2%</span>
                </div>
                <p class="text-secondary small mb-1">Total Pesanan</p>
                <h3 class="h4 fw-bold mb-0">45</h3>
            </div>
        </div>

        <!-- Pending -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon warning">
                        <span class="material-symbols-outlined">schedule</span>
                    </div>
                    <span class="badge-trend down">+2 Baru</span>
                </div>
                <p class="text-secondary small mb-1">Menunggu Pembayaran</p>
                <h3 class="h4 fw-bold mb-0">12</h3>
            </div>
        </div>

        <!-- Completed -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon success">
                        <span class="material-symbols-outlined">check_circle</span>
                    </div>
                    <span class="badge-trend up">+8.1%</span>
                </div>
                <p class="text-secondary small mb-1">Pesanan Selesai</p>
                <h3 class="h4 fw-bold mb-0">33</h3>
            </div>
        </div>
    </div>

    <!-- Chart and Products -->
    <div class="row g-4 mb-4">
        <!-- Sales Chart -->
        <div class="col-lg-8">
            <div class="chart-container h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="fw-bold mb-1">Statistik Penjualan</h5>
                        <p class="text-secondary small mb-0">7 hari terakhir</p>
                    </div>
                    <a href="#" class="text-primary text-decoration-none small fw-medium d-flex align-items-center gap-1">
                        Lihat Detail <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
                    </a>
                </div>

                <!-- Simple Bar Chart -->
                <div class="d-flex align-items-end justify-content-between gap-2" style="height: 280px;">
                    <div class="chart-bar" style="height: 40%;"></div>
                    <div class="chart-bar" style="height: 65%;"></div>
                    <div class="chart-bar" style="height: 45%;"></div>
                    <div class="chart-bar highlight" style="height: 80%;"></div>
                    <div class="chart-bar" style="height: 55%;"></div>
                    <div class="chart-bar" style="height: 90%;"></div>
                    <div class="chart-bar active" style="height: 75%;"></div>
                </div>
                <div class="d-flex justify-content-between text-secondary small mt-2 px-1">
                    <span>Sen</span>
                    <span>Sel</span>
                    <span>Rab</span>
                    <span>Kam</span>
                    <span>Jum</span>
                    <span>Sab</span>
                    <span>Min</span>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="col-lg-4">
            <div class="chart-container h-100 d-flex flex-column">
                <h5 class="fw-bold mb-4">Produk Terlaris</h5>

                <div class="d-flex flex-column gap-3 flex-grow-1">
                    <!-- Product 1 -->
                    <div class="product-item">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCMSG3QmzzTd7INWq-67XlFL4PgA8HxdWpovYl84-K_3HdXK4WCeHpC9I6uqT_1FGL_b134PuOox0kkCELB8TrSdde4OB1EC1zfu_akQQLbuwyFKamCd2Ixl_lsySMSussuqqbPI9baNaENYrvaLI1SBk1RZWQwNwn0dmF-EjNn5cSHnz1LLHSVJO-LHL6Bb3eS2B4NlATm-WnTEOMIgc4HrED6X-DFnEvkSShc9-TCSTGdOQR_xPA9mcLSUxVUE4BOSAChgV--0Qg"
                            alt="Telkomsel">
                        <div class="flex-grow-1 min-width-0">
                            <h6 class="fw-semibold mb-0 small text-truncate">Telkomsel Unlimited 30GB</h6>
                            <p class="text-secondary mb-0" style="font-size: 12px;">124 terjual minggu ini</p>
                        </div>
                        <span class="fw-bold small text-success">+15%</span>
                    </div>

                    <!-- Product 2 -->
                    <div class="product-item">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuA9KKQsO4r_eH4grUEc7IAVgkX5b73htd4ALymY1RWZYkqvO338xB3oqF1CJtfP4dLa7ma3fljhoatPz62VAU5_XFrihIxuZcW1yM1nbpvNJ6t-pMMnAEPX_mZ20Yl_ZeK2meGhIWnFfk0orno2B0i2E-e5CzOFvTgHq0KDVoC_cwykjuyK9OsfdRH4GOc9OP4g3GnD09SVwZ5yHQAx1m7B2cV5ei0QTWA4tdUetQ-74OcNfIyAb8rU6hi7N9_XQ76IcPHnKHeoRfY"
                            alt="XL">
                        <div class="flex-grow-1 min-width-0">
                            <h6 class="fw-semibold mb-0 small text-truncate">XL Prioritas Gold</h6>
                            <p class="text-secondary mb-0" style="font-size: 12px;">98 terjual minggu ini</p>
                        </div>
                        <span class="fw-bold small text-success">+8%</span>
                    </div>

                    <!-- Product 3 -->
                    <div class="product-item">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuARqQv9NXhv4oD1yzi_AyQrHYHCzENlxzmz5nT-WHWJD_Du_yNJu58IapHT9G8AEGN_qKwhgZmt0N_dhm9hYhGLsF_lUXZqApwqyXTsGfxfxAoEb3wWc81uQP20Qk9r2ZZHehAww5Q3ZCwvb_mFJg5rhJ_eYtjoXI3A9SMXHb2h6PK7xCXLmi0w_Kn4F4q73gBrtAPY7lOq6O_N4SBHobBQVugHfLLoalnJC5p26FXeKAEIUGGMLaE1CIfjV5QFFQkReMrcHnh0VUc"
                            alt="Indosat">
                        <div class="flex-grow-1 min-width-0">
                            <h6 class="fw-semibold mb-0 small text-truncate">Indosat Freedom 50GB</h6>
                            <p class="text-secondary mb-0" style="font-size: 12px;">86 terjual minggu ini</p>
                        </div>
                        <span class="fw-bold small text-danger">-2%</span>
                    </div>

                    <!-- Product 4 -->
                    <div class="product-item">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDw6N4gq42Hk3vUFgs5oXcwuMpFT5_Mg-L4sM96lWQiYqgO8e3y3LAPFy8fMpeKVr9SYWAb5nyHYwp4jmYKETmRabpCRXrMxSVSew3jWIttpPRilG4ZyxQUIgUFeU2hF4eWI9sv6mfipkz51I5PG-0MXaLluukMDECU6ArlGImAnBl1r_hGgxUS-UD99sMdOfoHsO1tY8_7YB7lJ8SDszRobMWYxT_t4bg0XWdiGRgKPzdAKu1l-s0_PGMCs9GkUbAs6YgMFe68GTQ"
                            alt="Axis">
                        <div class="flex-grow-1 min-width-0">
                            <h6 class="fw-semibold mb-0 small text-truncate">Axis Bronet 24 Jam</h6>
                            <p class="text-secondary mb-0" style="font-size: 12px;">65 terjual minggu ini</p>
                        </div>
                        <span class="fw-bold small text-success">+4%</span>
                    </div>
                </div>

                <button class="btn btn-outline-secondary w-100 mt-3">Lihat Semua Produk</button>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-3 overflow-hidden admin-table">
        <div class="d-flex justify-content-between align-items-center p-4 border-bottom">
            <h5 class="fw-bold mb-0">Pesanan Terbaru</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined" style="font-size: 18px;">filter_list</span>
                    Filter
                </button>
                <button class="btn btn-primary btn-sm d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined" style="font-size: 18px;">download</span>
                    Export
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Row 1 -->
                    <tr>
                        <td class="fw-medium">#ORD-2023-001</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-initial bg-primary-subtle text-primary">BC</div>
                                <div>
                                    <p class="fw-medium mb-0">Budi Cell</p>
                                    <p class="text-secondary mb-0" style="font-size: 12px;">Jakarta Selatan</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-secondary">12 Jan 2024</td>
                        <td><span class="status-badge pending">Menunggu Pembayaran</span></td>
                        <td class="fw-medium">Rp 5.250.000</td>
                        <td class="text-end">
                            <button class="btn btn-link text-secondary p-0">
                                <span class="material-symbols-outlined">more_vert</span>
                            </button>
                        </td>
                    </tr>

                    <!-- Row 2 -->
                    <tr>
                        <td class="fw-medium">#ORD-2023-002</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-initial" style="background-color: #ede9fe; color: #7c3aed;">MJ</div>
                                <div>
                                    <p class="fw-medium mb-0">Maju Jaya Reload</p>
                                    <p class="text-secondary mb-0" style="font-size: 12px;">Bandung</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-secondary">12 Jan 2024</td>
                        <td><span class="status-badge completed">Selesai</span></td>
                        <td class="fw-medium">Rp 12.800.000</td>
                        <td class="text-end">
                            <button class="btn btn-link text-secondary p-0">
                                <span class="material-symbols-outlined">more_vert</span>
                            </button>
                        </td>
                    </tr>

                    <!-- Row 3 -->
                    <tr>
                        <td class="fw-medium">#ORD-2023-003</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-initial" style="background-color: #dcfce7; color: #16a34a;">SP</div>
                                <div>
                                    <p class="fw-medium mb-0">Sari Pulsa</p>
                                    <p class="text-secondary mb-0" style="font-size: 12px;">Surabaya</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-secondary">11 Jan 2024</td>
                        <td><span class="status-badge processing">Diproses</span></td>
                        <td class="fw-medium">Rp 3.100.000</td>
                        <td class="text-end">
                            <button class="btn btn-link text-secondary p-0">
                                <span class="material-symbols-outlined">more_vert</span>
                            </button>
                        </td>
                    </tr>

                    <!-- Row 4 -->
                    <tr>
                        <td class="fw-medium">#ORD-2023-004</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-initial" style="background-color: #fef3c7; color: #d97706;">AK</div>
                                <div>
                                    <p class="fw-medium mb-0">Ahmad Konter</p>
                                    <p class="text-secondary mb-0" style="font-size: 12px;">Medan</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-secondary">11 Jan 2024</td>
                        <td><span class="status-badge cancelled">Dibatalkan</span></td>
                        <td class="fw-medium">Rp 1.500.000</td>
                        <td class="text-end">
                            <button class="btn btn-link text-secondary p-0">
                                <span class="material-symbols-outlined">more_vert</span>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center p-3 border-top">
            <p class="text-secondary small mb-0">Menampilkan 4 dari 45 pesanan</p>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary btn-sm" disabled>Sebelumnya</button>
                <button class="btn btn-outline-secondary btn-sm">Selanjutnya</button>
            </div>
        </div>
    </div>
@endsection