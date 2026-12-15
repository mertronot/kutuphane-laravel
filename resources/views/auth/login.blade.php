@extends('layouts.app')

@section('title', 'Kullanıcı Girişi')

@section('content')
<div style="max-width: 440px; margin: 2rem auto;">
    <div class="card">
        <div class="card-header" style="text-align: center; justify-content: center; padding: 1.5rem 1rem;">
            <div style="text-align: center;">
                <div class="brand-badge" style="margin: 0 auto 0.75rem; width: 3rem; height: 3rem; font-size: 1.5rem;">🔐</div>
                <h2 style="font-size: 1.35rem; color: var(--secondary);">Yönetici Girişi</h2>
                <p style="font-size: 0.875rem; color: var(--text-muted); margin-top: 0.25rem;">
                    Kütüphane yönetim paneline erişmek için giriş yapınız
                </p>
            </div>
        </div>
        <div class="card-body" style="padding: 1.75rem;">
            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">E-Posta Adresi</label>
                    <input type="email" name="email" id="email" value="{{ old('email', 'admin@bto303.edu.tr') }}" class="form-control @error('email') is-invalid @enderror" placeholder="ornek@bto303.edu.tr" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Şifre</label>
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
                    <input type="checkbox" name="remember" id="remember" style="cursor: pointer;">
                    <label for="remember" style="font-size: 0.875rem; color: var(--text-muted); cursor: pointer; margin-bottom: 0;">Beni Hatırla</label>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 0.5rem;">
                    🔑 Giriş Yap
                </button>
            </form>
        </div>
    </div>

    {{-- Test Giriş Bilgileri Kartı --}}
    <div class="card" style="border-style: dashed; background-color: #fafbfd;">
        <div class="card-body" style="padding: 1.25rem;">
            <h4 style="font-size: 0.925rem; color: var(--secondary); margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.4rem;">
                <span>ℹ️</span> <strong>Test Yönetici Bilgileri:</strong>
            </h4>
            <div style="font-size: 0.875rem; line-height: 1.6; color: var(--text-main);">
                <div><strong>E-posta:</strong> <code>admin@bto303.edu.tr</code></div>
                <div><strong>Şifre:</strong> <code>admin123</code></div>
                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.35rem;">
                    * Tüm kütüphane işlemleri yalnızca yetkili yöneticilere açıktır.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
