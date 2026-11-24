@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="login-card" style="max-width: 470px;">
        <!-- Brand Header -->
        <a href="{{ route('home') }}" class="login-brand">
            <x-app-logo />
            <x-brand-title />
        </a>

        <h1 class="login-title">Masuk ke Sistem IMO</h1>
        <p class="login-subtitle">BPS Kabupaten Nagan Raya — Kelola anggaran POK dengan transparan & cepat.</p>

        <form id="loginForm" action="{{ route('dashboard') }}" method="GET" novalidate>
            <!-- Email / NIP Input -->
            <div class="login-form-group">
                <label for="email" class="login-form-label">Alamat Email BPS / NIP</label>
                <div class="login-input-group">
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="login-input"
                        placeholder="nama@bps.go.id"
                        required
                    >
                    <i class="bi bi-envelope input-icon"></i>
                </div>
                <div class="invalid-feedback">Harap masukkan alamat email BPS yang valid.</div>
            </div>

            <!-- Password Input -->
            <div class="login-form-group">
                <label for="password" class="login-form-label">Kata Sandi</label>
                <div class="login-input-group">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="login-input login-input-password"
                        placeholder="Masukkan kata sandi"
                        required
                    >
                    <i class="bi bi-lock input-icon"></i>
                    <button type="button" id="toggle-password" class="password-toggle-btn" aria-label="Show password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <div class="invalid-feedback">Kata sandi wajib diisi.</div>
            </div>

            <!-- Remember Me -->
            <div class="login-options">
                <label class="custom-control-label">
                    <input type="checkbox" name="remember" class="custom-checkbox-input">
                    <span>Ingat Saya</span>
                </label>
                <a href="#" class="forgot-password-link">Lupa Kata Sandi?</a>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-login">
                <span>Masuk ke Sistem</span>
                <i class="bi bi-arrow-right"></i>
            </button>
        </form>

        <!-- Demo Quick Access Divider -->
        <div class="login-divider">Akses Demo Cepat (Tanpa Database)</div>

        <div class="d-flex flex-column gap-2">
            <a href="{{ route('dashboard') }}" class="btn-demo-role btn-demo-admin">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-shield-lock-fill fs-5"></i>
                    <span>
                        <span class="d-block">Masuk sebagai Admin Keuangan</span>
                        <small class="fw-normal opacity-75">Akses Master POK, Verifikasi Realisasi & SPJ</small>
                    </span>
                </span>
                <i class="bi bi-arrow-right-circle fs-5"></i>
            </a>

            <a href="{{ route('pegawai.dashboard') }}" class="btn-demo-role btn-demo-pegawai">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-people-fill fs-5"></i>
                    <span>
                        <span class="d-block">Masuk sebagai Pegawai Tim</span>
                        <small class="fw-normal opacity-75">Portal Tim Neraca Produksi, Keranjang & SPJ</small>
                    </span>
                </span>
                <i class="bi bi-arrow-right-circle fs-5"></i>
            </a>
        </div>

        <p class="login-footer-text mt-4">
            <a href="{{ route('home') }}"><i class="bi bi-arrow-left me-1"></i> Kembali ke Landing Page</a>
        </p>
    </div>
@endsection
