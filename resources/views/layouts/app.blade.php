<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'SimGrosir B2B - Wholesale SIM Cards' }}</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        :root {
            --bs-primary: #2463eb;
            --bs-secondary: #031811ff;
            --surface-light: #ffffff;
            --surface-dark: #1a202c;
            --background-light: #f8fafc;
            --background-dark: #111621;
            --bs-body-font-family: 'Inter', sans-serif;
            --bs-body-bg: var(--background-light);
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }

        body {
            font-family: var(--bs-body-font-family);
            background-color: var(--bs-body-bg);
        }

        /* Custom Utilities */
        .text-primary {
            color: var(--bs-primary) !important;
        }

        .bg-primary {
            background-color: var(--bs-primary) !important;
        }

        .fs-8 {
            font-size: 12px;
        }

        /* .text-secondary {
            color: var(--bs-secondary) !important;
        } */

        .rounded-xl {
            border-radius: 0.75rem !important;
        }

        .rounded-2xl {
            border-radius: 1rem !important;
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Navbar & Header */
        .header-section {
            background-color: var(--surface-light);
            border-bottom: 1px solid #e5e7eb;
        }

        .search-box {
            border: 1px solid #e5e7eb;
            background-color: var(--background-light);
            transition: all 0.2s;
        }

        .search-box:focus-within {
            border-color: var(--bs-primary);
            box-shadow: 0 0 0 2px rgba(36, 99, 235, 0.2);
        }

        /* Hero Section */
        .hero-section {
            background-color: var(--surface-light);
        }

        .hero-image-container {
            height: 500px;
            position: relative;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        @media (min-width: 992px) {
            .hero-image-container {
                height: 600px;
            }
        }

        .hero-overlay {
            background: linear-gradient(to right, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.4), transparent);
        }

        /* Cards and Elements */
        .hover-card {
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
        }

        .hover-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-color: rgba(36, 99, 235, 0.3);
        }

        /* Stats Card */
        .stats-card {
            background-color: var(--background-light);
            border: 1px solid transparent;
            transition: all 0.2s;
        }

        .stats-card:hover {
            border-color: #e5e7eb;
        }

        /* Product Card */
        .product-card {
            background-color: var(--background-light);
            border: 1px solid #e5e7eb;
            transition: all 0.3s;
        }

        .product-card:hover {
            transform: scale(1.02);
        }

        /* Buttons */
        .btn-primary {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }

        .btn-light-transparent {
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            backdrop-filter: blur(4px);
        }

        .btn-light-transparent:hover {
            background-color: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.5);
            color: white;
        }

        /* Footer */
        footer {
            background-color: var(--surface-light);
            border-top: 1px solid #e5e7eb;
        }
    </style>
</head>

<body>

    @include('partials.navbar')

    <main class="d-flex flex-column align-items-center w-100">
        @yield('content')
    </main>

    @include('partials.footer')

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>