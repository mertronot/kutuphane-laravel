@extends('layouts.app')

@section('title', 'Kitap Envanteri')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kitap Envanteri</h1>
        <p class="page-subtitle">Kütüphanede kayıtlı kitapların listesi, stok durumları ve arama filtreleri</p>
    </div>
    <div>
        <a href="{{ route('kitaps.create') }}" class="btn btn-primary">
            <span>➕</span> Yeni Kitap Ekle
        </a>
    </div>
</div>

<div class="filter-bar">
    <form action="{{ route('kitaps.index') }}" method="GET" class="filter-form">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Kitap adı, yazar veya ISBN ara..." class="form-control" style="max-width: 280px;">
        <select name="kategori_id" class="form-select" style="max-width: 220px;">
            <option value="">-- Tüm Kategoriler --</option>
            @foreach ($kategoriler as $kategori)
                <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                    {{ $kategori->ad }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-secondary btn-inline">🔍 Filtrele</button>
        @if (request()->hasAny(['q', 'kategori_id']))
            <a href="{{ route('kitaps.index') }}" class="btn btn-secondary btn-inline">Sıfırla</a>
        @endif
    </form>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Kitap Listesi (Toplam: {{ $kitaplar->total() }})</span>
    </div>
    @if ($kitaplar->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📖</div>
            <h3 class="empty-title">Henüz Kitap Bulunamadı</h3>
            <p class="empty-text">Arama kriterlerinize uygun kitap bulunamadı veya henüz envantere bir kitap eklenmedi.</p>
            <a href="{{ route('kitaps.create') }}" class="btn btn-primary">İlk Kitabı Ekle</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kitap Başlığı</th>
                        <th>Yazar</th>
                        <th>Kategori</th>
                        <th>ISBN</th>
                        <th>Stok Durumu</th>
                        <th style="text-align: right;">Eylemler</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kitaplar as $kitap)
                        <tr>
                            <td>#{{ $kitap->id }}</td>
                            <td>
                                <strong>{{ $kitap->baslik }}</strong>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $kitap->sayfa_sayisi }} sayfa</div>
                            </td>
                            <td>{{ $kitap->yazar }}</td>
                            <td>
                                <span class="badge badge-info">{{ $kitap->kategori->ad }}</span>
                            </td>
                            <td><code>{{ $kitap->isbn }}</code></td>
                            <td>
                                @if ($kitap->stok_sayisi > 0)
                                    <span class="badge badge-success">{{ $kitap->stok_sayisi }} Adet Mevcut</span>
                                @else
                                    <span class="badge badge-danger">Tükendi (0 Adet)</span>
                                @endif
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="{{ route('kitaps.show', $kitap) }}" class="btn btn-secondary btn-sm" title="Detay">👁️ İncele</a>
                                <a href="{{ route('kitaps.edit', $kitap) }}" class="btn btn-secondary btn-sm" title="Düzenle">✏️ Düzenle</a>
                                <form action="{{ route('kitaps.destroy', $kitap) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('“{{ $kitap->baslik }}” adlı kitabı silmek istediğinize emin misiniz?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Sil">🗑️ Sil</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body" style="padding-top: 0.5rem;">
            <div class="pagination-wrapper">
                {{ $kitaplar->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
