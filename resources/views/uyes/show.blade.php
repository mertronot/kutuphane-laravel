@extends('layouts.app')

@section('title', 'Üye Detayı: ' . $uye->ad_soyad)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $uye->ad_soyad }}</h1>
        <p class="page-subtitle">Üye No: {{ $uye->uye_no }} &bull; E-posta: {{ $uye->eposta }}</p>
    </div>
    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <a href="{{ route('uyes.index') }}" class="btn btn-secondary">⬅️ Üye Listesine Dön</a>
        <a href="{{ route('uyes.edit', $uye) }}" class="btn btn-secondary">✏️ Düzenle</a>
        <form action="{{ route('uyes.destroy', $uye) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('“{{ $uye->ad_soyad }}” adlı üyeyi silmek istediğinize emin misiniz?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">🗑️ Sil</button>
        </form>
    </div>
</div>

<div class="card" style="margin-bottom: 2rem;">
    <div class="card-header">
        <span class="card-title">👤 Üyelik Bilgileri</span>
    </div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <p><strong>Ad Soyad:</strong> {{ $uye->ad_soyad }}</p>
            <p><strong>Üye Numarası:</strong> <code>{{ $uye->uye_no }}</code></p>
            <p><strong>E-posta:</strong> {{ $uye->eposta }}</p>
            <p><strong>Telefon:</strong> {{ $uye->telefon }}</p>
            <p>
                <strong>Durum:</strong>
                @if ($uye->aktif_mi)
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
        <span class="card-title">📖 Üyenin Ödünç Geçmişi (Toplam: {{ $uye->oduncler->count() }})</span>
    </div>
    @if ($uye->oduncler->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <h3 class="empty-title">Ödünç Kaydı Bulunmuyor</h3>
            <p class="empty-text">Bu üye henüz kütüphaneden hiç kitap ödünç almamıştır.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ödünç No</th>
                        <th>Kitap</th>
                        <th>Ödünç Tarihi</th>
                        <th>Son Teslim</th>
                        <th>İade Tarihi</th>
                        <th>Durum</th>
                        <th style="text-align: right;">Eylem</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($uye->oduncler as $odunc)
                        <tr>
                            <td>#{{ $odunc->id }}</td>
                            <td>
                                <strong>{{ $odunc->kitap->baslik }}</strong>
                                <div style="font-size: 0.775rem; color: var(--text-muted);">{{ $odunc->kitap->yazar }}</div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($odunc->odunc_tarihi)->format('d.m.Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($odunc->son_teslim_tarihi)->format('d.m.Y') }}</td>
                            <td>{{ $odunc->iade_tarihi ? \Carbon\Carbon::parse($odunc->iade_tarihi)->format('d.m.Y') : '—' }}</td>
                            <td>
                                @if ($odunc->durum === 'devam_ediyor')
                                    <span class="badge badge-warning">Devam Ediyor</span>
                                @elseif ($odunc->durum === 'iade_edildi')
                                    <span class="badge badge-success">İade Edildi</span>
                                @else
                                    <span class="badge badge-danger">Gecikmiş</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ route('oduncs.show', $odunc) }}" class="btn btn-secondary btn-sm">👁️ İncele</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
