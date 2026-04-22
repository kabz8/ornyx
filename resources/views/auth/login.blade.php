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
</style>
@php
    $shopName = \App\Models\Setting::getValue('shop_name', 'BrewBliss');
    $logo = \App\Models\Setting::getValue('logo', '');
    $defaultLogo = asset('branding/brew-bliss-black.png');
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
