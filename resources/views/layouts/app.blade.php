<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Ornyx Perfumes') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('branding/favicon.png') }}">

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-light" style="font-family:'DM Sans','Segoe UI',Arial,sans-serif;">
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm border-bottom">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    @php($logo = \App\Models\Setting::getValue('logo', ''))
                    @php($defaultLogo = asset('branding/orynx-logo.png'))
                    <img src="{{ $logo ? asset('storage/'.$logo) : $defaultLogo }}" alt="Ornyx Perfumes" style="height:46px;max-width:220px;object-fit:contain;">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto"></ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (!request()->routeIs('login'))
                                @if (Route::has('login'))
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                    </li>
                                @endif

                                @if (Route::has('register'))
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                    </li>
                                @endif
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle text-dark" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            <div class="container-fluid px-4">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif
                @auth
                    <div class="mb-3 d-flex gap-2 flex-wrap">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('dashboard') }}">Dashboard</a>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('pos.index') }}">POS</a>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('orders.index') }}">Orders</a>
                        @if(auth()->user()->role === 'admin')
                            <a class="btn btn-sm btn-outline-warning position-relative" href="{{ route('change-requests.admin') }}">
                                Approvals
                                @if(($pendingApprovalCount ?? 0) > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $pendingApprovalCount }}</span>
                                @endif
                            </a>
                        @else
                            <a class="btn btn-sm btn-outline-warning position-relative" href="{{ route('change-requests.index') }}">
                                My Requests
                                @if(($requestUpdatesCount ?? 0) > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $requestUpdatesCount }}</span>
                                @endif
                            </a>
                        @endif
                        @if(auth()->user()->role === 'admin')
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('categories.index') }}">Categories</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('products.index') }}">Products</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('stock.index') }}">Stock</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('reports.index') }}">Reports</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('expenses.index') }}">Expenses</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('purchases.index') }}">Purchases</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('services.index') }}">Services</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('customers.index') }}">Customers</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('suppliers.index') }}">Suppliers</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('invoices.index') }}">Invoices</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('settings.edit') }}">Settings</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('users.index') }}">Users</a>
                        @endif
                    </div>
                @endauth
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
