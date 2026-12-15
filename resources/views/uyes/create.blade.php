@extends('layouts.app')

@section('title', 'Yeni Üye Ekle')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Yeni Üye Ekle</h1>
        <p class="page-subtitle">Kütüphaneye yeni bir okuyucu/üye kaydı oluşturun</p>
    </div>
    <div>
        <a href="{{ route('uyes.index') }}" class="btn btn-secondary">
            <span>⬅️</span> Üye Listesine Dön
        </a>
    </div>
</div>

<div class="card" style="max-width: 640px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">Üye Bilgileri</span>
    </div>
    <div class="card-body">
        <form action="{{ route('uyes.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="ad_soyad" class="form-label">Ad Soyad <span style="color: var(--danger)">*</span></label>
                <input type="text" name="ad_soyad" id="ad_soyad" value="{{ old('ad_soyad') }}" class="form-control @error('ad_soyad') is-invalid @enderror" placeholder="Örn: Ayşe Yılmaz" required>
                @error('ad_soyad')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="eposta" class="form-label">E-Posta Adresi <span style="color: var(--danger)">*</span></label>
                <input type="email" name="eposta" id="eposta" value="{{ old('eposta') }}" class="form-control @error('eposta') is-invalid @enderror" placeholder="Örn: ayse.yilmaz@bto303.edu.tr" required>
                @error('eposta')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="telefon" class="form-label">Telefon Numarası <span style="color: var(--danger)">*</span></label>
                <input type="text" name="telefon" id="telefon" value="{{ old('telefon') }}" class="form-control @error('telefon') is-invalid @enderror" placeholder="Örn: 0532-123-4567" required>
                @error('telefon')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="uye_no" class="form-label">Üye Numarası <span style="color: var(--danger)">*</span></label>
                <input type="text" name="uye_no" id="uye_no" value="{{ old('uye_no', 'UYE-' . rand(20000, 99999)) }}" class="form-control @error('uye_no') is-invalid @enderror" placeholder="Örn: UYE-10025" required>
                @error('uye_no')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem; margin-top: 1rem;">
                <input type="checkbox" name="aktif_mi" id="aktif_mi" value="1" {{ old('aktif_mi', '1') ? 'checked' : '' }} style="cursor: pointer;">
                <label for="aktif_mi" style="font-size: 0.9rem; font-weight: 500; cursor: pointer; margin-bottom: 0;">Üyelik Aktif (Kitap Ödünç Alabilir)</label>
            </div>

            <div style="display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1.5rem;">
                <a href="{{ route('uyes.index') }}" class="btn btn-secondary btn-inline">İptal</a>
                <button type="submit" class="btn btn-primary btn-inline">💾 Üyeyi Kaydet</button>
            </div>
        </form>
    </div>
</div>
@endsection
