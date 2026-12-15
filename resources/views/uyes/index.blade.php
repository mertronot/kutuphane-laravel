@extends('layouts.app')

@section('title', 'Kütüphane Üyeleri')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kütüphane Üyeleri</h1>
        <p class="page-subtitle">Kayıtlı okuyucular, üyelik durumları ve aktif ödünç sayıları</p>
    </div>
    <div>
        <a href="{{ route('uyes.create') }}" class="btn btn-primary">
            <span>➕</span> Yeni Üye Ekle
        </a>
    </div>
</div>

<div class="filter-bar">
    <form action="{{ route('uyes.index') }}" method="GET" class="filter-form">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Üye adı, üye no veya e-posta ara..." class="form-control" style="max-width: 320px;">
        <button type="submit" class="btn btn-secondary btn-inline">🔍 Filtrele</button>
        @if (request()->filled('q'))
            <a href="{{ route('uyes.index') }}" class="btn btn-secondary btn-inline">Sıfırla</a>
        @endif
    </form>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Üye Listesi (Toplam: {{ $uyeler->total() }})</span>
    </div>
    @if ($uyeler->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">👥</div>
            <h3 class="empty-title">Üye Bulunamadı</h3>
            <p class="empty-text">Arama kriterlerine uygun üye kaydı bulunmamaktadır.</p>
            <a href="{{ route('uyes.create') }}" class="btn btn-primary">Yeni Üye Ekle</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Üye No</th>
                        <th>Ad Soyad</th>
                        <th>E-posta</th>
                        <th>Telefon</th>
                        <th>Durum</th>
                        <th>Aktif Ödünç</th>
                        <th style="text-align: right;">Eylemler</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($uyeler as $uye)
                        <tr>
                            <td><code>{{ $uye->uye_no }}</code></td>
                            <td><strong>{{ $uye->ad_soyad }}</strong></td>
                            <td>{{ $uye->eposta }}</td>
                            <td>{{ $uye->telefon }}</td>
                            <td>
                                @if ($uye->aktif_mi)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Askıda / Pasif</span>
                                @endif
                            </td>
                            <td>
                                @if ($uye->aktif_odunc_sayisi > 0)
                                    <span class="badge badge-warning">{{ $uye->aktif_odunc_sayisi }} Kitap</span>
                                @else
                                    <span class="badge badge-info">0 Kitap</span>
                                @endif
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="{{ route('uyes.show', $uye) }}" class="btn btn-secondary btn-sm" title="Detay">👁️ İncele</a>
                                <a href="{{ route('uyes.edit', $uye) }}" class="btn btn-secondary btn-sm" title="Düzenle">✏️ Düzenle</a>
                                <form action="{{ route('uyes.destroy', $uye) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('“{{ $uye->ad_soyad }}” adlı üyeyi silmek istediğinize emin misiniz?');">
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
                {{ $uyeler->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
