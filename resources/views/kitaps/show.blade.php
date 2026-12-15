@extends('layouts.app')

@section('title', 'Kitap Detayı: ' . $kitap->baslik)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $kitap->baslik }}</h1>
        <p class="page-subtitle">Yazar: {{ $kitap->yazar }} &bull; Kategori: {{ $kitap->kategori->ad }}</p>
    </div>
    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <a href="{{ route('kitaps.index') }}" class="btn btn-secondary">⬅️ Envantere Dön</a>
        <a href="{{ route('kitaps.edit', $kitap) }}" class="btn btn-secondary">✏️ Düzenle</a>
        @if ($kitap->stok_sayisi > 0)
            <a href="{{ route('oduncs.create', ['kitap_id' => $kitap->id]) }}" class="btn btn-primary">🔄 Ödünç Ver</a>
        @endif
        <form action="{{ route('kitaps.destroy', $kitap) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('“{{ $kitap->baslik }}” adlı kitabı silmek istediğinize emin misiniz?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">🗑️ Sil</button>
        </form>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <span class="card-title">📖 Kitap Künyesi</span>
        </div>
        <div class="card-body">
            <p style="margin-bottom: 0.6rem;"><strong>Kitap Adı:</strong> {{ $kitap->baslik }}</p>
            <p style="margin-bottom: 0.6rem;"><strong>Yazar:</strong> {{ $kitap->yazar }}</p>
            <p style="margin-bottom: 0.6rem;"><strong>Kategori:</strong> <a href="{{ route('kategoris.show', $kitap->kategori) }}">{{ $kitap->kategori->ad }}</a></p>
            <p style="margin-bottom: 0.6rem;"><strong>ISBN:</strong> <code>{{ $kitap->isbn }}</code></p>
            <p style="margin-bottom: 0.6rem;"><strong>Sayfa Sayısı:</strong> {{ $kitap->sayfa_sayisi }}</p>
            <p style="margin-bottom: 0.6rem;">
                <strong>Stok Durumu:</strong>
                @if ($kitap->stok_sayisi > 0)
                    <span class="badge badge-success">{{ $kitap->stok_sayisi }} Adet Mevcut</span>
                @else
                    <span class="badge badge-danger">Tükendi (0 Adet)</span>
                @endif
            </p>
            <p style="margin-bottom: 0;"><strong>Kayıt Tarihi:</strong> {{ $kitap->created_at->format('d.m.Y H:i') }}</p>
        </div>
    </div>

    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <span class="card-title">🏷️ Kategori Açıklaması</span>
        </div>
        <div class="card-body">
            <h4 style="margin-bottom: 0.5rem; color: var(--secondary);">{{ $kitap->kategori->ad }}</h4>
            <p style="color: var(--text-muted); font-size: 0.925rem; line-height: 1.6;">
                {{ $kitap->kategori->aciklama ?? 'Bu kategori için açıklama girilmemiş.' }}
            </p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">🔄 Bu Kitaba Ait Ödünç Geçmişi (Toplam: {{ $kitap->oduncler->count() }})</span>
    </div>
    @if ($kitap->oduncler->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <h3 class="empty-title">Ödünç Geçmişi Yok</h3>
            <p class="empty-text">Bu kitap henüz hiçbir üyeye ödünç verilmemiştir.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ödünç No</th>
                        <th>Üye</th>
                        <th>Ödünç Tarihi</th>
                        <th>Son Teslim</th>
                        <th>İade Tarihi</th>
                        <th>Durum</th>
                        <th>Notlar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kitap->oduncler as $odunc)
                        <tr>
                            <td>#{{ $odunc->id }}</td>
                            <td>
                                <strong>{{ $odunc->uye->ad_soyad }}</strong>
                                <div style="font-size: 0.775rem; color: var(--text-muted);">{{ $odunc->uye->uye_no }}</div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($odunc->odunc_tarihi)->format('d.m.Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($odunc->son_teslim_tarihi)->format('d.m.Y') }}</td>
                            <td>
                                {{ $odunc->iade_tarihi ? \Carbon\Carbon::parse($odunc->iade_tarihi)->format('d.m.Y') : '—' }}
                            </td>
                            <td>
                                @if ($odunc->durum === 'devam_ediyor')
                                    <span class="badge badge-warning">Devam Ediyor</span>
                                @elseif ($odunc->durum === 'iade_edildi')
                                    <span class="badge badge-success">İade Edildi</span>
                                @else
                                    <span class="badge badge-danger">Gecikmiş</span>
                                @endif
                            </td>
                            <td>{{ $odunc->notlar ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
