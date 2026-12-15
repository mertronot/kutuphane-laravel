@extends('layouts.app')

@section('title', 'Ödünç İşlemleri')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Ödünç İşlemleri</h1>
        <p class="page-subtitle">Kitap ödünç verme, takip, iade alma ve gecikme durumları</p>
    </div>
    <div>
        <a href="{{ route('oduncs.create') }}" class="btn btn-primary">
            <span>➕</span> Yeni Ödünç Ver
        </a>
    </div>
</div>

<div class="filter-bar">
    <form action="{{ route('oduncs.index') }}" method="GET" class="filter-form">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Kitap adı, üye adı veya üye no ara..." class="form-control" style="max-width: 280px;">
        <select name="durum" class="form-select" style="max-width: 220px;">
            <option value="">-- Tüm Durumlar --</option>
            <option value="devam_ediyor" {{ request('durum') == 'devam_ediyor' ? 'selected' : '' }}>🟡 Devam Ediyor</option>
            <option value="iade_edildi" {{ request('durum') == 'iade_edildi' ? 'selected' : '' }}>🟢 İade Edildi</option>
            <option value="gecikmis" {{ request('durum') == 'gecikmis' ? 'selected' : '' }}>🔴 Gecikmiş</option>
        </select>
        <button type="submit" class="btn btn-secondary btn-inline">🔍 Filtrele</button>
        @if (request()->hasAny(['q', 'durum']))
            <a href="{{ route('oduncs.index') }}" class="btn btn-secondary btn-inline">Sıfırla</a>
        @endif
    </form>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Ödünç Kayıtları (Toplam: {{ $oduncler->total() }})</span>
    </div>
    @if ($oduncler->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">🔄</div>
            <h3 class="empty-title">Ödünç Kaydı Bulunamadı</h3>
            <p class="empty-text">Filtre kriterlerinize uygun kayıt bulunamadı veya henüz hiçbir kitap ödünç verilmedi.</p>
            <a href="{{ route('oduncs.create') }}" class="btn btn-primary">Yeni Ödünç Kaydı Aç</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kayıt No</th>
                        <th>Kitap</th>
                        <th>Üye</th>
                        <th>Ödünç Tarihi</th>
                        <th>Son Teslim</th>
                        <th>Durum</th>
                        <th style="text-align: right;">Eylemler</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($oduncler as $odunc)
                        <tr>
                            <td>#{{ $odunc->id }}</td>
                            <td>
                                <strong>{{ $odunc->kitap->baslik }}</strong>
                                <div style="font-size: 0.775rem; color: var(--text-muted);">{{ $odunc->kitap->yazar }}</div>
                            </td>
                            <td>
                                <strong>{{ $odunc->uye->ad_soyad }}</strong>
                                <div style="font-size: 0.775rem; color: var(--text-muted);">{{ $odunc->uye->uye_no }}</div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($odunc->odunc_tarihi)->format('d.m.Y') }}</td>
                            <td>
                                <div>{{ \Carbon\Carbon::parse($odunc->son_teslim_tarihi)->format('d.m.Y') }}</div>
                                @if ($odunc->durum !== 'iade_edildi' && \Carbon\Carbon::parse($odunc->son_teslim_tarihi)->isPast())
                                    <span style="font-size: 0.75rem; color: var(--danger); font-weight: 600;">Süre Geçti!</span>
                                @endif
                            </td>
                            <td>
                                @if ($odunc->durum === 'devam_ediyor')
                                    <span class="badge badge-warning">Devam Ediyor</span>
                                @elseif ($odunc->durum === 'iade_edildi')
                                    <span class="badge badge-success">İade Edildi</span>
                                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 2px;">
                                        {{ $odunc->iade_tarihi ? \Carbon\Carbon::parse($odunc->iade_tarihi)->format('d.m.Y') : '' }}
                                    </div>
                                @else
                                    <span class="badge badge-danger">Gecikmiş</span>
                                @endif
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="{{ route('oduncs.show', $odunc) }}" class="btn btn-secondary btn-sm" title="Detay">👁️ İncele</a>

                                @if ($odunc->durum !== 'iade_edildi')
                                    <form action="{{ route('oduncs.iade', $odunc) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-secondary btn-sm" title="İade Al" style="color: var(--success); font-weight: 600;">
                                            📥 İade Al
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('oduncs.edit', $odunc) }}" class="btn btn-secondary btn-sm" title="Düzenle">✏️ Düzenle</a>

                                <form action="{{ route('oduncs.destroy', $odunc) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('#{{ $odunc->id }} numaralı ödünç kaydını silmek istediğinize emin misiniz?');">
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
                {{ $oduncler->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
