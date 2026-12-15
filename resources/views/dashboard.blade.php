@extends('layouts.app')

@section('title', 'Yönetim Paneli')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">📊 Yönetim Paneli</h1>
        <p class="page-subtitle">Hoş geldiniz, <strong>{{ Auth::user()->name }}</strong> — Kütüphane sistemi genel durumu</p>
    </div>
    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <a href="{{ route('kitaps.create') }}" class="btn btn-primary btn-sm btn-inline">➕ Kitap Ekle</a>
        <a href="{{ route('uyes.create') }}" class="btn btn-secondary btn-sm btn-inline">👤 Üye Ekle</a>
        <a href="{{ route('oduncs.create') }}" class="btn btn-secondary btn-sm btn-inline">📤 Ödünç Ver</a>
    </div>
</div>

{{-- İstatistik Kartları --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 2rem;">

    <a href="{{ route('kitaps.index') }}" style="text-decoration: none;">
        <div class="card" style="margin-bottom: 0; transition: transform 0.15s ease, box-shadow 0.15s ease; cursor: pointer;"
             onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='var(--shadow-lg)'"
             onmouseout="this.style.transform=''; this.style.boxShadow=''">
            <div class="card-body" style="text-align: center; padding: 1.5rem 1rem;">
                <div style="font-size: 2.25rem; margin-bottom: 0.5rem;">📖</div>
                <div style="font-size: 2rem; font-weight: 700; color: var(--primary); line-height: 1;">{{ $istatistikler['toplam_kitap'] }}</div>
                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em;">Toplam Kitap</div>
            </div>
        </div>
    </a>

    <a href="{{ route('kitaps.index') }}" style="text-decoration: none;">
        <div class="card" style="margin-bottom: 0; transition: transform 0.15s ease, box-shadow 0.15s ease; cursor: pointer;"
             onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='var(--shadow-lg)'"
             onmouseout="this.style.transform=''; this.style.boxShadow=''">
            <div class="card-body" style="text-align: center; padding: 1.5rem 1rem;">
                <div style="font-size: 2.25rem; margin-bottom: 0.5rem;">✅</div>
                <div style="font-size: 2rem; font-weight: 700; color: var(--success); line-height: 1;">{{ $istatistikler['stoktaki_kitap'] }}</div>
                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em;">Stokta Mevcut</div>
            </div>
        </div>
    </a>

    <a href="{{ route('uyes.index') }}" style="text-decoration: none;">
        <div class="card" style="margin-bottom: 0; transition: transform 0.15s ease, box-shadow 0.15s ease; cursor: pointer;"
             onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='var(--shadow-lg)'"
             onmouseout="this.style.transform=''; this.style.boxShadow=''">
            <div class="card-body" style="text-align: center; padding: 1.5rem 1rem;">
                <div style="font-size: 2.25rem; margin-bottom: 0.5rem;">👥</div>
                <div style="font-size: 2rem; font-weight: 700; color: #8b5cf6; line-height: 1;">{{ $istatistikler['toplam_uye'] }}</div>
                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em;">Kayıtlı Üye</div>
            </div>
        </div>
    </a>

    <a href="{{ route('oduncs.index', ['durum' => 'devam_ediyor']) }}" style="text-decoration: none;">
        <div class="card" style="margin-bottom: 0; transition: transform 0.15s ease, box-shadow 0.15s ease; cursor: pointer;"
             onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='var(--shadow-lg)'"
             onmouseout="this.style.transform=''; this.style.boxShadow=''">
            <div class="card-body" style="text-align: center; padding: 1.5rem 1rem;">
                <div style="font-size: 2.25rem; margin-bottom: 0.5rem;">🔄</div>
                <div style="font-size: 2rem; font-weight: 700; color: var(--warning); line-height: 1;">{{ $istatistikler['aktif_odunc'] }}</div>
                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em;">Aktif Ödünç</div>
            </div>
        </div>
    </a>

    <a href="{{ route('oduncs.index', ['durum' => 'gecikmis']) }}" style="text-decoration: none;">
        <div class="card" style="margin-bottom: 0; transition: transform 0.15s ease, box-shadow 0.15s ease; cursor: pointer;"
             onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='var(--shadow-lg)'"
             onmouseout="this.style.transform=''; this.style.boxShadow=''">
            <div class="card-body" style="text-align: center; padding: 1.5rem 1rem;">
                <div style="font-size: 2.25rem; margin-bottom: 0.5rem;">⚠️</div>
                <div style="font-size: 2rem; font-weight: 700; color: var(--danger); line-height: 1;">{{ $istatistikler['gecikmis_odunc'] }}</div>
                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em;">Gecikmiş</div>
            </div>
        </div>
    </a>

    <a href="{{ route('kategoris.index') }}" style="text-decoration: none;">
        <div class="card" style="margin-bottom: 0; transition: transform 0.15s ease, box-shadow 0.15s ease; cursor: pointer;"
             onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='var(--shadow-lg)'"
             onmouseout="this.style.transform=''; this.style.boxShadow=''">
            <div class="card-body" style="text-align: center; padding: 1.5rem 1rem;">
                <div style="font-size: 2.25rem; margin-bottom: 0.5rem;">🏷️</div>
                <div style="font-size: 2rem; font-weight: 700; color: var(--accent); line-height: 1;">{{ $istatistikler['toplam_kategori'] }}</div>
                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em;">Kategori</div>
            </div>
        </div>
    </a>

</div>

{{-- Son Ödünç Kayıtları --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">🕐 Son Ödünç İşlemleri</span>
        <a href="{{ route('oduncs.index') }}" class="btn btn-secondary btn-sm btn-inline">Tümünü Gör →</a>
    </div>
    @if ($sonOduncler->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">🔄</div>
            <h3 class="empty-title">Henüz Ödünç Kaydı Yok</h3>
            <p class="empty-text">Kütüphanede henüz hiçbir ödünç işlemi gerçekleştirilmedi.</p>
            <a href="{{ route('oduncs.create') }}" class="btn btn-primary">İlk Ödüncü Kaydet</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kitap</th>
                        <th>Üye</th>
                        <th>Ödünç Tarihi</th>
                        <th>Son Teslim</th>
                        <th>Durum</th>
                        <th style="text-align: right;">Detay</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sonOduncler as $odunc)
                        <tr>
                            <td>
                                <strong>{{ $odunc->kitap->baslik }}</strong>
                                <div style="font-size: 0.775rem; color: var(--text-muted);">{{ $odunc->kitap->yazar }}</div>
                            </td>
                            <td>
                                <strong>{{ $odunc->uye->ad_soyad }}</strong>
                                <div style="font-size: 0.775rem; color: var(--text-muted);">{{ $odunc->uye->uye_no }}</div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($odunc->odunc_tarihi)->format('d.m.Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($odunc->son_teslim_tarihi)->format('d.m.Y') }}</td>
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
                                <a href="{{ route('oduncs.show', $odunc) }}" class="btn btn-secondary btn-sm btn-inline">👁️ İncele</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Hızlı Erişim Linkleri --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem; margin-top: 1.5rem;">
    <a href="{{ route('kitaps.index') }}" class="card" style="margin-bottom: 0; text-decoration: none; transition: transform 0.15s ease, box-shadow 0.15s ease;"
       onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-md)'"
       onmouseout="this.style.transform=''; this.style.boxShadow=''">
        <div class="card-body" style="display: flex; align-items: center; gap: 1rem;">
            <div style="font-size: 1.75rem;">📚</div>
            <div>
                <div style="font-weight: 600; color: var(--secondary);">Kitap Envanteri</div>
                <div style="font-size: 0.825rem; color: var(--text-muted);">Kitap ekle, düzenle, ara</div>
            </div>
        </div>
    </a>
    <a href="{{ route('uyes.index') }}" class="card" style="margin-bottom: 0; text-decoration: none; transition: transform 0.15s ease, box-shadow 0.15s ease;"
       onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-md)'"
       onmouseout="this.style.transform=''; this.style.boxShadow=''">
        <div class="card-body" style="display: flex; align-items: center; gap: 1rem;">
            <div style="font-size: 1.75rem;">👥</div>
            <div>
                <div style="font-weight: 600; color: var(--secondary);">Üye Yönetimi</div>
                <div style="font-size: 0.825rem; color: var(--text-muted);">Üye kayıt, düzenle, sil</div>
            </div>
        </div>
    </a>
    <a href="{{ route('oduncs.index') }}" class="card" style="margin-bottom: 0; text-decoration: none; transition: transform 0.15s ease, box-shadow 0.15s ease;"
       onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-md)'"
       onmouseout="this.style.transform=''; this.style.boxShadow=''">
        <div class="card-body" style="display: flex; align-items: center; gap: 1rem;">
            <div style="font-size: 1.75rem;">🔄</div>
            <div>
                <div style="font-weight: 600; color: var(--secondary);">Ödünç İşlemleri</div>
                <div style="font-size: 0.825rem; color: var(--text-muted);">Ödünç ver, iade al, takip et</div>
            </div>
        </div>
    </a>
    <a href="{{ route('kategoris.index') }}" class="card" style="margin-bottom: 0; text-decoration: none; transition: transform 0.15s ease, box-shadow 0.15s ease;"
       onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-md)'"
       onmouseout="this.style.transform=''; this.style.boxShadow=''">
        <div class="card-body" style="display: flex; align-items: center; gap: 1rem;">
            <div style="font-size: 1.75rem;">🏷️</div>
            <div>
                <div style="font-weight: 600; color: var(--secondary);">Kategori Yönetimi</div>
                <div style="font-size: 0.825rem; color: var(--text-muted);">Kitap türlerini düzenle</div>
            </div>
        </div>
    </a>
</div>
@endsection
