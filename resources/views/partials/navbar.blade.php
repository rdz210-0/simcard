<header class="sticky-top header-section py-3 shadow-sm z-3">
    <div class="container-xl d-flex flex-column">
        <div class="d-flex align-items-center justify-content-between gap-3">

            <!-- Logo -->
            <div class="d-flex align-items-center gap-3 text-primary">
                <div class="d-flex align-items-center justify-content-center rounded p-2"
                    style="background-color: rgba(36, 99, 235, 0.1); width: 40px; height: 40px;">
                    <span class="material-symbols-outlined fs-4">sim_card</span>
                </div>
                <h2 class="h5 fw-bold m-0 d-none d-sm-block text-dark">SimGrosir B2B</h2>
            </div>

            <!-- Search Bar (Desktop) -->
            <div class="d-none d-md-flex flex-fill mx-4" style="max-width: 600px;">
                <div class="search-box w-100 d-flex align-items-center rounded-3 overflow-hidden" style="height: 44px;">
                    <span class="material-symbols-outlined text-secondary px-3" style="color: #616e89;">search</span>
                    <input type="text" class="form-control border-0 shadow-none bg-transparent"
                        placeholder="Search by SKU, Operator, or Plan...">
                    <button class="btn btn-sm btn-light fw-semibold text-secondary me-1"
                        style="background-color: #e5e7eb; color: #616e89;">Operators</button>
                </div>
            </div>

            <!-- Right Actions -->
            <div class="d-flex align-items-center gap-3">
                <div class="d-none d-lg-flex align-items-center gap-4 me-2">
                    <a href="/catalog" class="text-decoration-none fw-medium" style="color: #616e89;">Catalog</a>
                    <a href="#" class="text-decoration-none fw-medium" style="color: #616e89;">Bulk Order</a>
                    <a href="#" class="text-decoration-none fw-medium" style="color: #616e89;">Partners</a>
                </div>

                <button class="btn btn-primary d-none d-sm-flex align-items-center fw-bold shadow-sm"
                    style="height: 40px;">
                    Quick Order
                </button>

                <div class="d-flex gap-2">
                    @auth
                        <a href="{{ route('cart') }}"
                            class="btn btn-light d-flex align-items-center justify-content-center p-0 rounded-3 position-relative"
                            style="width: 40px; height: 40px; color: #616e89;">
                            <span class="material-symbols-outlined">shopping_cart</span>
                            <span
                                class="position-absolute top-0 end-0 translate-middle p-1 bg-danger border border-light rounded-circle"
                                style="top: 8px !important; right: 8px !important;"></span>
                        </a>
                        <button class="btn btn-light d-flex align-items-center justify-content-center p-0 rounded-3"
                            style="width: 40px; height: 40px; color: #616e89;">
                            <span class="material-symbols-outlined">notifications</span>
                        </button>
                        <div class="dropdown">
                            <div class="rounded-circle overflow-hidden border ms-2 dropdown-toggle"
                                style="width: 40px; height: 40px; cursor: pointer;" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDOqz0mNjKrONyjwgvM1Ego7JS_dZxJZ4n52jltl8SWS9aMcXLMhOLUDuYxCTeAkvAcEkH-AdisXlcznSOEVFaP0PC4Lhu4mQqDf2TcKgqYz0i73rgD0CX2gA3v45sUHuOvX6u0lG87iJT6pINw-wNKpaontpXYZpYekmju1lzurUytNAbL3jUJJpfb7T5m-UCF85Yynx4apZ3sFvWpL83gWzY8UdsffZ9ZmyoBscnVhtt3diIefAX438ew5LE3i6sP1icKgMLh-64"
                                    class="w-100 h-100 object-fit-cover" alt="Profile">
                            </div>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><span class="dropdown-item-text fw-bold">{{ Auth::user()->name }}</span></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="{{ route('profile.index') }}">Profil Saya</a></li>
                                <li><a class="dropdown-item" href="{{ route('orders.index') }}">Pesanan Saya</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary fw-medium"
                            style="height: 40px;">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary fw-bold" style="height: 40px;">Register</a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Mobile Search -->
        <div class="d-md-none mt-3">
            <div class="search-box w-100 d-flex align-items-center rounded-3 overflow-hidden" style="height: 40px;">
                <span class="material-symbols-outlined text-secondary px-3"
                    style="font-size: 18px; color: #616e89;">search</span>
                <input type="text" class="form-control border-0 shadow-none bg-transparent" placeholder="Search...">
            </div>
        </div>
    </div>
</header>