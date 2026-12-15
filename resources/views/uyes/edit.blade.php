@extends('layouts.app')

@section('title', 'Üye Düzenle: ' . $uye->ad_soyad)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Üye Düzenle</h1>
        <p class="page-subtitle">“{{ $uye->ad_soyad }}” adlı üyenin bilgilerini güncelleyin</p>
    </div>
    <div>
        <a href="{{ route('uyes.index') }}" class="btn btn-secondary">
            <span>⬅️</span> Üye Listesine Dön
        </a>
    </div>
</div>

<div class="card" style="max-width: 640px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">Üye Bilgilerini Güncelle</span>
    </div>
    <div class="card-body">
        <form action="{{ route('uyes.update', $uye) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="ad_soyad" class="form-label">Ad Soyad <span style="color: var(--danger)">*</span></label>
                <input type="text" name="ad_soyad" id="ad_soyad" value="{{ old('ad_soyad', $uye->ad_soyad) }}" class="form-control @error('ad_soyad') is-invalid @enderror" required>
                @error('ad_soyad')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="eposta" class="form-label">E-Posta Adresi <span style="color: var(--danger)">*</span></label>
                <input type="email" name="eposta" id="eposta" value="{{ old('eposta', $uye->eposta) }}" class="form-control @error('eposta') is-invalid @enderror" required>
                @error('eposta')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="telefon" class="form-label">Telefon Numarası <span style="color: var(--danger)">*</span></label>
                <input type="text" name="telefon" id="telefon" value="{{ old('telefon', $uye->telefon) }}" class="form-control @error('telefon') is-invalid @enderror" required>
                @error('telefon')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="uye_no" class="form-label">Üye Numarası <span style="color: var(--danger)">*</span></label>
                <input type="text" name="uye_no" id="uye_no" value="{{ old('uye_no', $uye->uye_no) }}" class="form-control @error('uye_no') is-invalid @enderror" required>
                @error('uye_no')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem; margin-top: 1rem;">
                <input type="checkbox" name="aktif_mi" id="aktif_mi" value="1" {{ old('aktif_mi', $uye->aktif_mi) ? 'checked' : '' }} style="cursor: pointer;">
                <label for="aktif_mi" style="font-size: 0.9rem; font-weight: 500; cursor: pointer; margin-bottom: 0;">Üyelik Aktif (Kitap Ödünç Alabilir)</label>
            </div>

            <div style="display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1.5rem;">
                <a href="{{ route('uyes.index') }}" class="btn btn-secondary btn-inline">İptal</a>
                <button type="submit" class="btn btn-primary btn-inline">💾 Değişiklikleri Güncelle</button>
            </div>
        </form>
    </div>
</div>
@endsection
