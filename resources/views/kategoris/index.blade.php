@extends('layouts.app')

@section('title', 'Kategoriler')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kitap Kategorileri</h1>
        <p class="page-subtitle">Kütüphane kitaplarının sınıflandırıldığı tematik kategoriler</p>
    </div>
    <div>
        <a href="{{ route('kategoris.create') }}" class="btn btn-primary">
            <span>➕</span> Yeni Kategori Ekle
        </a>
    </div>
</div>

<div class="filter-bar">
    <form action="{{ route('kategoris.index') }}" method="GET" class="filter-form">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Kategori adı ara..." class="form-control" style="max-width: 320px;">
        <button type="submit" class="btn btn-secondary btn-inline">🔍 Filtrele</button>
        @if (request()->filled('q'))
            <a href="{{ route('kategoris.index') }}" class="btn btn-secondary btn-inline">Sıfırla</a>
        @endif
    </form>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Kategori Listesi (Toplam: {{ $kategoriler->total() }})</span>
    </div>
    @if ($kategoriler->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">🏷️</div>
            <h3 class="empty-title">Kategori Bulunamadı</h3>
            <p class="empty-text">Arama kriterlerine uygun kategori kaydı bulunamadı.</p>
            <a href="{{ route('kategoris.create') }}" class="btn btn-primary">Yeni Kategori Ekle</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kategori Adı</th>
                        <th>Açıklama</th>
                        <th>Kayıtlı Kitap Sayısı</th>
                        <th style="text-align: right;">Eylemler</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kategoriler as $kategori)
                        <tr>
                            <td>#{{ $kategori->id }}</td>
                            <td><strong>{{ $kategori->ad }}</strong></td>
                            <td style="color: var(--text-muted); max-width: 380px;">{{ $kategori->aciklama ?? '—' }}</td>
                            <td>
                                <span class="badge badge-info">{{ $kategori->kitaplar_count }} Kitap</span>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="{{ route('kategoris.show', $kategori) }}" class="btn btn-secondary btn-sm" title="Detay">👁️ Kitaplar</a>
                                <a href="{{ route('kategoris.edit', $kategori) }}" class="btn btn-secondary btn-sm" title="Düzenle">✏️ Düzenle</a>
                                <form action="{{ route('kategoris.destroy', $kategori) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('“{{ $kategori->ad }}” adlı kategoriyi silmek istediğinize emin misiniz?');">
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
                {{ $kategoriler->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
