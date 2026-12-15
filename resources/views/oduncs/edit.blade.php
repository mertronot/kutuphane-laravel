@extends('layouts.app')

@section('title', 'Ödünç Kaydı Düzenle #' . $odunc->id)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Ödünç Kaydı Düzenle</h1>
        <p class="page-subtitle">#{{ $odunc->id }} numaralı ödünç kaydının durumunu veya teslim tarihlerini güncelleyin</p>
    </div>
    <div>
        <a href="{{ route('oduncs.index') }}" class="btn btn-secondary">
            <span>⬅️</span> Listeye Geri Dön
        </a>
    </div>
</div>

<div class="card" style="max-width: 720px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">Ödünç Bilgileri (#{{ $odunc->id }})</span>
    </div>
    <div class="card-body">
        <form action="{{ route('oduncs.update', $odunc) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="kitap_id" class="form-label">Kitap <span style="color: var(--danger)">*</span></label>
                <select name="kitap_id" id="kitap_id" class="form-select @error('kitap_id') is-invalid @enderror" required>
                    <option value="">-- Kitap Seçiniz --</option>
                    @foreach ($kitaplar as $kitap)
                        <option value="{{ $kitap->id }}" {{ old('kitap_id', $odunc->kitap_id) == $kitap->id ? 'selected' : '' }}>
                            {{ $kitap->baslik }} (Stok: {{ $kitap->stok_sayisi }})
                        </option>
                    @endforeach
                </select>
                @error('kitap_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="uye_id" class="form-label">Üye <span style="color: var(--danger)">*</span></label>
                <select name="uye_id" id="uye_id" class="form-select @error('uye_id') is-invalid @enderror" required>
                    <option value="">-- Üye Seçiniz --</option>
                    @foreach ($uyeler as $uye)
                        <option value="{{ $uye->id }}" {{ old('uye_id', $odunc->uye_id) == $uye->id ? 'selected' : '' }}>
                            {{ $uye->ad_soyad }} ({{ $uye->uye_no }})
                        </option>
                    @endforeach
                </select>
                @error('uye_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="durum" class="form-label">Ödünç Durumu <span style="color: var(--danger)">*</span></label>
                <select name="durum" id="durum" class="form-select @error('durum') is-invalid @enderror" required>
                    <option value="devam_ediyor" {{ old('durum', $odunc->durum) == 'devam_ediyor' ? 'selected' : '' }}>🟡 Devam Ediyor</option>
                    <option value="iade_edildi" {{ old('durum', $odunc->durum) == 'iade_edildi' ? 'selected' : '' }}>🟢 İade Edildi</option>
                    <option value="gecikmis" {{ old('durum', $odunc->durum) == 'gecikmis' ? 'selected' : '' }}>🔴 Gecikmiş</option>
                </select>
                @error('durum')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div class="form-group">
                    <label for="odunc_tarihi" class="form-label">Ödünç Tarihi <span style="color: var(--danger)">*</span></label>
                    <input type="date" name="odunc_tarihi" id="odunc_tarihi" value="{{ old('odunc_tarihi', $odunc->odunc_tarihi ? \Carbon\Carbon::parse($odunc->odunc_tarihi)->format('Y-m-d') : '') }}" class="form-control @error('odunc_tarihi') is-invalid @enderror" required>
                    @error('odunc_tarihi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="son_teslim_tarihi" class="form-label">Son Teslim Tarihi <span style="color: var(--danger)">*</span></label>
                    <input type="date" name="son_teslim_tarihi" id="son_teslim_tarihi" value="{{ old('son_teslim_tarihi', $odunc->son_teslim_tarihi ? \Carbon\Carbon::parse($odunc->son_teslim_tarihi)->format('Y-m-d') : '') }}" class="form-control @error('son_teslim_tarihi') is-invalid @enderror" required>
                    @error('son_teslim_tarihi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="iade_tarihi" class="form-label">Gerçekleşen İade Tarihi</label>
                    <input type="date" name="iade_tarihi" id="iade_tarihi" value="{{ old('iade_tarihi', $odunc->iade_tarihi ? \Carbon\Carbon::parse($odunc->iade_tarihi)->format('Y-m-d') : '') }}" class="form-control @error('iade_tarihi') is-invalid @enderror">
                    @error('iade_tarihi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="notlar" class="form-label">Açıklama / Notlar</label>
                <textarea name="notlar" id="notlar" rows="3" class="form-control @error('notlar') is-invalid @enderror">{{ old('notlar', $odunc->notlar) }}</textarea>
                @error('notlar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1.5rem;">
                <a href="{{ route('oduncs.index') }}" class="btn btn-secondary btn-inline">İptal</a>
                <button type="submit" class="btn btn-primary btn-inline">💾 Değişiklikleri Kaydet</button>
            </div>
        </form>
    </div>
</div>
@endsection
