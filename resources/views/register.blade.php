<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - {{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7f8;
        }

        .form-control {
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            border-color: #e2e8f0;
        }

        .form-control:focus {
            border-color: #3d9cf5;
            box-shadow: 0 0 0 4px rgba(61, 156, 245, 0.1);
        }

        .btn-primary {
            background-color: #3d9cf5;
            border-color: #3d9cf5;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .text-primary {
            color: #3d9cf5 !important;
        }
    </style>
</head>

<body class="d-flex min-vh-100 w-100 overflow-hidden">
    <div class="row w-100 m-0 p-0 flex-grow-1">
        <!-- Left Side: Visual/Branding -->
        <div class="col-lg-6 d-none d-lg-flex flex-column position-relative bg-dark text-white p-0 overflow-hidden">
            <!-- Background Image -->
            <div class="position-absolute top-0 start-0 w-100 h-100"
                style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAgeYkSiykpMqNq0xJ4plc8B6nTQpJRisT_SST2tJgURZNoeb8USG4OfldqEELF6H_c_IG_ji_8bgeiXXxdjcUVCKZ6vdt4da_xwZeAiv0k7Zt9ErkM3W8h2lZnvyo5A-mMEX-X09pNv1-0O6XMYwVuL_ultUJ7AToWIXQ8R5slHalwMR9gVmj8CYXAjModVzmugOiHeeQdlwaJX8XvCMXufR6d9KolnQcLyeKR6d4yn72uWbcMfODssd1DWNmYub4g86JM0aTqjdc'); background-size: cover; background-position: center; opacity: 0.6;">
            </div>

            <!-- Overlays -->
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-to-t"
                style="background: linear-gradient(to top, rgba(16, 25, 34, 0.9), rgba(61, 156, 245, 0.3)); mix-blend-mode: multiply;">
            </div>
            <div class="position-absolute top-0 start-0 w-100 h-100"
                style="background: linear-gradient(to bottom, transparent, rgba(16, 25, 34, 0.8));"></div>

            <!-- Content -->
            <div class="position-relative z-1 h-100 d-flex flex-column justify-content-between p-5 p-xl-5">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3 bg-white bg-opacity-10 backdrop-blur text-white shadow-sm"
                        style="width: 40px; height: 40px;">
                        <span class="material-symbols-outlined fs-4">sim_card</span>
                    </div>
                    <span class="fs-5 fw-bold text-white tracking-tight">B2B Sim Wholesale</span>
                </div>

                <div style="max-width: 480px;">
                    <h3 class="display-6 fw-bold mb-4 ls-tight">Empowering Global Connectivity</h3>
                    <p class="fs-5 text-secondary-emphasis text-light opacity-75 mb-5 lh-base">
                        Join thousands of partners scaling their telecommunications business with our reliable wholesale
                        infrastructure.
                    </p>

                    <div class="d-flex gap-4">
                        <div class="d-flex flex-column">
                            <span class="h4 fw-bold mb-0">150+</span>
                            <span class="small text-light opacity-75">Countries Supported</span>
                        </div>
                        <div class="vr bg-white opacity-25 my-1" style="width: 1px;"></div>
                        <div class="d-flex flex-column">
                            <span class="h4 fw-bold mb-0">99.9%</span>
                            <span class="small text-light opacity-75">Uptime Guarantee</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Register Form -->
        <div class="col-lg-6 d-flex flex-column justify-content-center align-items-center bg-white overflow-auto">
            <div class="w-100 px-4 py-5" style="max-width: 480px;">
                <!-- Mobile Logo -->
                <div class="d-flex align-items-center gap-2 mb-4 d-lg-none">
                    <div
                        class="d-flex align-items-center justify-content-center rounded bg-primary bg-opacity-10 text-primary p-2">
                        <span class="material-symbols-outlined fs-5">sim_card</span>
                    </div>
                    <span class="fs-5 fw-bold text-dark">B2B Sim Wholesale</span>
                </div>

                <div class="mb-5">
                    <h1 class="h2 fw-bold text-dark mb-2">Create Partner Account</h1>
                    <p class="text-secondary mb-0">Sign up to access wholesale SIM pricing and tools.</p>
                </div>

                <form action="{{ route('register.store') }}" method="POST" class="d-flex flex-column gap-3">
                    @csrf
                    <!-- Full Name -->
                    <div>
                        <label for="name" class="form-label fw-medium text-dark small">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                            placeholder="Enter your full name">
                    </div>

                    <!-- Email/Phone -->
                    <div>
                        <label for="identifier" class="form-label fw-medium text-dark small">Email Address or Phone
                            Number</label>
                        <input type="text" class="form-control" id="identifier"
                            placeholder="Enter email or phone number" name="identifier">
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="form-label fw-medium text-dark small">Password</label>
                        <div class="position-relative">
                            <input type="password" class="form-control pe-5" id="password"
                                placeholder="Create a password" name="password">
                            <button type="button"
                                class="btn btn-link text-secondary position-absolute top-50 end-0 translate-middle-y text-decoration-none p-2 d-flex align-items-center">
                                <span class="material-symbols-outlined fs-5">visibility</span>
                            </button>
                        </div>
                    </div>

                    <!-- Terms -->
                    <div class="form-check d-flex align-items-center gap-2">
                        <input class="form-check-input mt-0" type="checkbox" id="terms">
                        <label class="form-check-label small text-secondary" for="terms">
                            I agree to the <a href="#" class="text-decoration-none text-primary fw-medium">Terms of
                                Service</a> and <a href="#" class="text-decoration-none text-primary fw-medium">Privacy
                                Policy</a>
                        </label>
                    </div>

                    <!-- Submit -->
                    <button type="submit"
                        class="btn btn-primary w-100 py-3 mt-2 shadow-sm text-decoration-none">Register</button>

                    <!-- Divider -->
                    <div class="d-flex align-items-center my-2">
                        <hr class="flex-grow-1 my-0 text-secondary opacity-25">
                        <span class="px-3 text-secondary small">Or</span>
                        <hr class="flex-grow-1 my-0 text-secondary opacity-25">
                    </div>

                    <!-- Login Link -->
                    <div class="text-center small">
                        <span class="text-secondary">Already have an account?</span>
                        <a href="{{ route('login') }}"
                            class="text-decoration-none fw-semibold text-primary ms-1 d-inline-flex align-items-center gap-1">
                            Log in here
                            <span class="material-symbols-outlined fs-6" style="font-size: 1rem;">arrow_forward</span>
                        </a>
                    </div>
                </form>

                <div class="mt-5 d-flex justify-content-center gap-4 small text-secondary">
                    <a href="#" class="text-decoration-none text-secondary hover-text-dark">Privacy Policy</a>
                    <a href="#" class="text-decoration-none text-secondary hover-text-dark">Help Center</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>