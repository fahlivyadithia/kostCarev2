@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="col-md-8 col-lg-5 col-xl-4 my-4">
    <div class="card kc-card p-4 p-md-5">
        <div class="mb-4 text-center">
            <div class="kc-icon-box mx-auto mb-3" style="width: 54px; height: 54px; background: var(--kc-green-soft); color: var(--kc-green);">
                <i class="bi bi-stars fs-3"></i>
            </div>
            <div class="fw-bold small text-uppercase kc-link-green" style="letter-spacing: .06em;">Layanan Kebersihan Kampus</div>
            <h1 class="h3 fw-bold mt-2 mb-1">Selamat Datang</h1>
            <p class="kc-muted small mb-0">Masuk ke akun KostCare untuk memesan atau mengelola layanan kebersihan.</p>
        </div>

        @include('partials.alerts')

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg fs-6" placeholder="nama@kostcare.test" required autofocus autocomplete="username">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Password</label>
                <input type="password" name="password" class="form-control form-control-lg fs-6" placeholder="••••••••" required autocomplete="current-password">
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small" for="remember">Ingat saya</label>
            </div>
            <button class="btn btn-success btn-lg w-100 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
            </button>
        </form>
    </div>
</div>
@endsection
