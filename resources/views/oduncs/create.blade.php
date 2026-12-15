@extends('layouts.app')

@section('title', 'Yeni Ödünç Ver')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Yeni Ödünç Ver</h1>
        <p class="page-subtitle">Üyeye kütüphane envanterinden kitap ödünç teslimi yapın</p>
    </div>
    <div>
        <a href="{{ route('oduncs.index') }}" class="btn btn-secondary">
            <span>⬅️</span> Listeye Geri Dön
        </a>
    </div>
</div>

<div class="alert alert-warning" style="max-width: 720px; margin: 0 auto 1.5rem;">
    <span>ℹ️</span>
    <div>
        <strong>Ödünç Verme İş Kuralları:</strong>
        <ul style="margin-top: 0.35rem; padding-left: 1.25rem; font-size: 0.875rem;">
            <li>Yalnızca stok adedi 1 veya daha fazla olan kitaplar ödünç verilebilir (ödünç verildiğinde stok otomatik düşer).</li>
            <li>Askıya alınmış (pasif) üyelere veya gecikmiş teslimi bulunan üyelere yeni kitap verilemez.</li>
            <li>Bir üyenin aynı anda en fazla 3 adet aktif ödünç kitabı bulunabilir.</li>
        </ul>
    </div>
</div>

<div class="card" style="max-width: 720px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">Ödünç Formu</span>
    </div>
    <div class="card-body">
        <form action="{{ route('oduncs.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="kitap_id" class="form-label">Ödünç Verilecek Kitap <span style="color: var(--danger)">*</span></label>
                <select name="kitap_id" id="kitap_id" class="form-select @error('kitap_id') is-invalid @enderror" required>
                    <option value="">-- Kitap Seçiniz --</option>
                    @foreach ($kitaplar as $kitap)
                        <option value="{{ $kitap->id }}" {{ (old('kitap_id', request('kitap_id')) == $kitap->id) ? 'selected' : '' }}>
                            {{ $kitap->baslik }} (Yazar: {{ $kitap->yazar }} | Kalan Stok: {{ $kitap->stok_sayisi }})
                        </option>
                    @endforeach
                </select>
                @error('kitap_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="uye_id" class="form-label">Kitabı Alacak Üye <span style="color: var(--danger)">*</span></label>
                <select name="uye_id" id="uye_id" class="form-select @error('uye_id') is-invalid @enderror" required>
                    <option value="">-- Aktif Üye Seçiniz --</option>
                    @foreach ($uyeler as $uye)
                        <option value="{{ $uye->id }}" {{ old('uye_id') == $uye->id ? 'selected' : '' }}>
                            {{ $uye->ad_soyad }} (No: {{ $uye->uye_no }} | E-posta: {{ $uye->eposta }})
                        </option>
                    @endforeach
                </select>
                @error('uye_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="odunc_tarihi" class="form-label">Ödünç Tarihi <span style="color: var(--danger)">*</span></label>
                    <input type="date" name="odunc_tarihi" id="odunc_tarihi" value="{{ old('odunc_tarihi', date('Y-m-d')) }}" class="form-control @error('odunc_tarihi') is-invalid @enderror" required>
                    @error('odunc_tarihi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="son_teslim_tarihi" class="form-label">Son Teslim Tarihi <span style="color: var(--danger)">*</span></label>
                    <input type="date" name="son_teslim_tarihi" id="son_teslim_tarihi" value="{{ old('son_teslim_tarihi', date('Y-m-d', strtotime('+15 days'))) }}" class="form-control @error('son_teslim_tarihi') is-invalid @enderror" required>
                    @error('son_teslim_tarihi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="notlar" class="form-label">Açıklama / Notlar</label>
                <textarea name="notlar" id="notlar" rows="3" class="form-control @error('notlar') is-invalid @enderror" placeholder="Varsa teslim durumuyla veya üye talebiyle ilgili notlar...">{{ old('notlar') }}</textarea>
                @error('notlar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1.5rem;">
                <a href="{{ route('oduncs.index') }}" class="btn btn-secondary btn-inline">İptal</a>
                <button type="submit" class="btn btn-primary btn-inline">🔄 Ödünç Kaydını Oluştur</button>
            </div>
        </form>
    </div>
</div>
@endsection
