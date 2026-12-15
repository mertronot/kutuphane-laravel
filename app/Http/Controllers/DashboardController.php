<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Kitap;
use App\Models\Odunc;
use App\Models\Uye;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the library management dashboard with key statistics.
     */
    public function index(): View
    {
        $istatistikler = [
            'toplam_kitap' => Kitap::count(),
            'toplam_uye' => Uye::count(),
            'aktif_odunc' => Odunc::whereIn('durum', ['devam_ediyor'])->count(),
            'gecikmis_odunc' => Odunc::where('durum', 'gecikmis')->count(),
            'toplam_kategori' => Kategori::count(),
            'stoktaki_kitap' => Kitap::where('stok_sayisi', '>', 0)->count(),
        ];

        $sonOduncler = Odunc::with(['kitap', 'uye'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact('istatistikler', 'sonOduncler'));
    }
}
