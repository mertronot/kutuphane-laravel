@extends('layouts.app')

@section('title', 'Ödünç Detayı #' . $odunc->id)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Ödünç İşlemi Detayı (#{{ $odunc->id }})</h1>
        <p class="page-subtitle">Kitap: {{ $odunc->kitap->baslik }} &bull; Üye: {{ $odunc->uye->ad_soyad }}</p>
    </div>
    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <a href="{{ route('oduncs.index') }}" class="btn btn-secondary">⬅️ Listeye Dön</a>
        @if ($odunc->durum !== 'iade_edildi')
            <form action="{{ route('oduncs.iade', $odunc) }}" method="POST" style="display: inline-block;">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-primary">📥 İade Al</button>
            </form>
        @endif
        <a href="{{ route('oduncs.edit', $odunc) }}" class="btn btn-secondary">✏️ Düzenle</a>
        <form action="{{ route('oduncs.destroy', $odunc) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('#{{ $odunc->id }} numaralı ödünç kaydını silmek istediğinize emin misiniz?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">🗑️ Sil</button>
        </form>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    {{-- Kitap Bilgileri --}}
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <span class="card-title">📖 İlgili Kitap Bilgileri</span>
        </div>
        <div class="card-body">
            <p style="margin-bottom: 0.6rem;"><strong>Kitap:</strong> <a href="{{ route('kitaps.show', $odunc->kitap) }}">{{ $odunc->kitap->baslik }}</a></p>
            <p style="margin-bottom: 0.6rem;"><strong>Yazar:</strong> {{ $odunc->kitap->yazar }}</p>
            <p style="margin-bottom: 0.6rem;"><strong>Kategori:</strong> {{ $odunc->kitap->kategori->ad }}</p>
            <p style="margin-bottom: 0.6rem;"><strong>ISBN:</strong> <code>{{ $odunc->kitap->isbn }}</code></p>
            <p style="margin-bottom: 0;"><strong>Kütüphane Mevcut Stoku:</strong> {{ $odunc->kitap->stok_sayisi }} Adet</p>
        </div>
    </div>

    {{-- Üye Bilgileri --}}
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <span class="card-title">👤 Kitabı Alan Üye</span>
        </div>
        <div class="card-body">
            <p style="margin-bottom: 0.6rem;"><strong>Ad Soyad:</strong> {{ $odunc->uye->ad_soyad }}</p>
            <p style="margin-bottom: 0.6rem;"><strong>Üye Numarası:</strong> <code>{{ $odunc->uye->uye_no }}</code></p>
            <p style="margin-bottom: 0.6rem;"><strong>E-posta:</strong> {{ $odunc->uye->eposta }}</p>
            <p style="margin-bottom: 0.6rem;"><strong>Telefon:</strong> {{ $odunc->uye->telefon }}</p>
            <p style="margin-bottom: 0;">
                <strong>Üyelik Durumu:</strong>
                @if ($odunc->uye->aktif_mi)
                    <span class="badge badge-success">Aktif</span>
                @else
                    <span class="badge badge-danger">Askıda / Pasif</span>
                @endif
            </p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">📋 Ödünç Durum ve Zaman Takibi</span>
    </div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem; margin-bottom: 1.5rem;">
            <div>
                <span class="form-label">Mevcut Durum</span>
                @if ($odunc->durum === 'devam_ediyor')
                    <span class="badge badge-warning" style="font-size: 0.95rem; padding: 0.4rem 0.8rem;">Devam Ediyor</span>
                @elseif ($odunc->durum === 'iade_edildi')
                    <span class="badge badge-success" style="font-size: 0.95rem; padding: 0.4rem 0.8rem;">İade Edildi</span>
                @else
                    <span class="badge badge-danger" style="font-size: 0.95rem; padding: 0.4rem 0.8rem;">Gecikmiş</span>
                @endif
            </div>

            <div>
                <span class="form-label">Ödünç Alınma Tarihi</span>
                <strong>{{ \Carbon\Carbon::parse($odunc->odunc_tarihi)->format('d.m.Y') }}</strong>
            </div>

            <div>
                <span class="form-label">Son Teslim Tarihi</span>
                <strong>{{ \Carbon\Carbon::parse($odunc->son_teslim_tarihi)->format('d.m.Y') }}</strong>
            </div>

            <div>
                <span class="form-label">Gerçekleşen İade Tarihi</span>
                <strong>{{ $odunc->iade_tarihi ? \Carbon\Carbon::parse($odunc->iade_tarihi)->format('d.m.Y') : 'Henüz İade Edilmedi' }}</strong>
            </div>
        </div>

        <div>
            <span class="form-label">İşlem Notları</span>
            <div style="background-color: var(--bg-body); padding: 1rem; border-radius: var(--radius-md); border: 1px solid var(--border); font-size: 0.925rem;">
                {{ $odunc->notlar ?? 'Bu ödünç işlemine ilişkin ek not girilmemiş.' }}
            </div>
        </div>
    </div>
</div>
@endsection
