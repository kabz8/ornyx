@extends('layouts.app')

@section('content')
<style>
    .login-wrap {
        font-family: "DM Sans", "Segoe UI", Arial, sans-serif;
        min-height: calc(100vh - 140px);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .brand-box {
        background: #ffffff;
        color: #111827;
        border-radius: 14px;
        height: 100%;
        padding: 28px 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-right: 1px solid #e5e7eb;
    }
    .brand-mark {
        width: min(280px, 92%);
        height: auto;
        border-radius: 12px;
        display: block;
        background: #fff;
        margin: 0 auto;
    }
    .brand-mark img { width: 100%; height: auto; object-fit: contain; display: block; }
    .login-panel { background: #fff; }
    .login-panel .text-muted { color: #6b7280 !important; }
    .btn-black {
        background: #111 !important;
        border-color: #111 !important;
        color: #fff !important;
        font-weight: 700;
    }
    .btn-black:hover { background: #000 !important; border-color: #000 !important; }
    .login-link { color: #111; text-decoration: none; font-weight: 500; }
    .login-link:hover { text-decoration: underline; color: #000; }
    .demo-box {
        margin-top: 1.25rem;
        padding: 0.875rem 1rem;
        border: 1px dashed #d1d5db;
        border-radius: 10px;
        background: #f9fafb;
    }
    .demo-box h6 {
        margin: 0 0 0.625rem;
        font-size: 0.8125rem;
        font-weight: 700;
        color: #374151;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .demo-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.375rem 0;
        font-size: 0.875rem;
    }
    .demo-row + .demo-row { border-top: 1px solid #e5e7eb; margin-top: 0.25rem; padding-top: 0.625rem; }
    .demo-meta { color: #4b5563; line-height: 1.35; }
    .demo-meta strong { color: #111827; font-weight: 600; }
    .demo-use {
        border: 1px solid #111;
        background: #fff;
        color: #111;
        border-radius: 999px;
        padding: 0.25rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .demo-use:hover { background: #111; color: #fff; }
</style>
@php
    $shopName = \App\Models\Setting::getValue('shop_name', 'Ornyx Perfumes');
    $logo = \App\Models\Setting::getValue('logo', '');
    $defaultLogo = asset('branding/orynx-logo.png');
@endphp
<div class="container login-wrap">
    <div class="row justify-content-center w-100">
        <div class="col-lg-11 col-xl-11 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <div class="brand-box">
                                <img class="brand-mark" src="{{ $logo ? asset('storage/'.$logo) : $defaultLogo }}" alt="{{ $shopName }} logo">
                            </div>
                        </div>
                        <div class="col-md-8 p-4 p-md-5 login-panel">
                            <h5 class="mb-2">{{ __('Login') }}</h5>
                            <p class="text-muted mb-4">Sign in to continue.</p>
                            <form method="POST" action="{{ route('login') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="email" class="form-label">{{ __('E-Mail Address') }}</label>
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                    @error('email')
                                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">{{ __('Password') }}</label>
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                                    @error('password')
                                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="remember">{{ __('Remember Me') }}</label>
                                    </div>
                                    @if (Route::has('password.request'))
                                        <a class="small login-link" href="{{ route('password.request') }}">{{ __('Forgot Password?') }}</a>
                                    @endif
                                </div>
                                <button type="submit" class="btn btn-black w-100">{{ __('Login') }}</button>
                            </form>

                            <div class="demo-box">
                                <h6>Demo Accounts</h6>
                                <div class="demo-row">
                                    <div class="demo-meta">
                                        <strong>Admin</strong><br>
                                        admin@orynx.test / password
                                    </div>
                                    <button type="button" class="demo-use" data-email="admin@orynx.test" data-password="password">Use</button>
                                </div>
                                <div class="demo-row">
                                    <div class="demo-meta">
                                        <strong>Cashier</strong><br>
                                        cashier@orynx.test / password
                                    </div>
                                    <button type="button" class="demo-use" data-email="cashier@orynx.test" data-password="password">Use</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.querySelectorAll('.demo-use').forEach(function (button) {
        button.addEventListener('click', function () {
            document.getElementById('email').value = button.dataset.email;
            document.getElementById('password').value = button.dataset.password;
        });
    });
</script>
@endsection
