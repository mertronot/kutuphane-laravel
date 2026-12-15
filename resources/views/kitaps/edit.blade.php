@extends('layouts.app')

@section('title', 'Kitap Düzenle: ' . $kitap->baslik)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kitap Düzenle</h1>
        <p class="page-subtitle">“{{ $kitap->baslik }}” adlı kitabın bilgilerini güncelleyin</p>
    </div>
    <div>
        <a href="{{ route('kitaps.index') }}" class="btn btn-secondary">
            <span>⬅️</span> Listeye Geri Dön
        </a>
    </div>
</div>

<div class="card" style="max-width: 720px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">Kitap Bilgilerini Güncelle</span>
    </div>
    <div class="card-body">
        <form action="{{ route('kitaps.update', $kitap) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="baslik" class="form-label">Kitap Başlığı <span style="color: var(--danger)">*</span></label>
                <input type="text" name="baslik" id="baslik" value="{{ old('baslik', $kitap->baslik) }}" class="form-control @error('baslik') is-invalid @enderror" required>
                @error('baslik')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="yazar" class="form-label">Yazar Adı <span style="color: var(--danger)">*</span></label>
                <input type="text" name="yazar" id="yazar" value="{{ old('yazar', $kitap->yazar) }}" class="form-control @error('yazar') is-invalid @enderror" required>
                @error('yazar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="kategori_id" class="form-label">Kategori <span style="color: var(--danger)">*</span></label>
                <select name="kategori_id" id="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                    <option value="">-- Kategori Seçiniz --</option>
                    @foreach ($kategoriler as $kategori)
                        <option value="{{ $kategori->id }}" {{ old('kategori_id', $kitap->kategori_id) == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->ad }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="isbn" class="form-label">ISBN Numarası <span style="color: var(--danger)">*</span></label>
                <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $kitap->isbn) }}" class="form-control @error('isbn') is-invalid @enderror" required>
                @error('isbn')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="sayfa_sayisi" class="form-label">Sayfa Sayısı <span style="color: var(--danger)">*</span></label>
                    <input type="number" name="sayfa_sayisi" id="sayfa_sayisi" value="{{ old('sayfa_sayisi', $kitap->sayfa_sayisi) }}" min="1" class="form-control @error('sayfa_sayisi') is-invalid @enderror" required>
                    @error('sayfa_sayisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="stok_sayisi" class="form-label">Mevcut Stok Adedi <span style="color: var(--danger)">*</span></label>
                    <input type="number" name="stok_sayisi" id="stok_sayisi" value="{{ old('stok_sayisi', $kitap->stok_sayisi) }}" min="0" class="form-control @error('stok_sayisi') is-invalid @enderror" required>
                    @error('stok_sayisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1.5rem;">
                <a href="{{ route('kitaps.index') }}" class="btn btn-secondary btn-inline">İptal</a>
                <button type="submit" class="btn btn-primary btn-inline">💾 Değişiklikleri Güncelle</button>
            </div>
        </form>
    </div>
</div>
@endsection
