@extends('layouts.app')

@section('title', 'Kategori: ' . $kategori->ad)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $kategori->ad }}</h1>
        <p class="page-subtitle">{{ $kategori->aciklama ?? 'Bu kategori için detaylı açıklama bulunmamaktadır.' }}</p>
    </div>
    <div>
        <a href="{{ route('kategoris.index') }}" class="btn btn-secondary">⬅️ Kategori Listesine Dön</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">📖 Bu Kategorideki Kitaplar (Toplam: {{ $kategori->kitaplar->count() }})</span>
    </div>
    @if ($kategori->kitaplar->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📖</div>
            <h3 class="empty-title">Bu Kategoride Henüz Kitap Yok</h3>
            <p class="empty-text">Bu kategoriye ait henüz bir kitap kaydı eklenmemiştir.</p>
            <a href="{{ route('kitaps.create') }}" class="btn btn-primary">Yeni Kitap Ekle</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kitap Başlığı</th>
                        <th>Yazar</th>
                        <th>ISBN</th>
                        <th>Sayfa</th>
                        <th>Stok</th>
                        <th style="text-align: right;">Eylem</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kategori->kitaplar as $kitap)
                        <tr>
                            <td><strong>{{ $kitap->baslik }}</strong></td>
                            <td>{{ $kitap->yazar }}</td>
                            <td><code>{{ $kitap->isbn }}</code></td>
                            <td>{{ $kitap->sayfa_sayisi }}</td>
                            <td>
                                @if ($kitap->stok_sayisi > 0)
                                    <span class="badge badge-success">{{ $kitap->stok_sayisi }} Adet</span>
                                @else
                                    <span class="badge badge-danger">Tükendi</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ route('kitaps.show', $kitap) }}" class="btn btn-secondary btn-sm">👁️ İncele</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
