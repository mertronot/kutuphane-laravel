<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOduncRequest;
use App\Http\Requests\UpdateOduncRequest;
use App\Models\Kitap;
use App\Models\Odunc;
use App\Models\Uye;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OduncController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Odunc::with(['kitap', 'uye']);

        // Durum filtresi
        if ($request->filled('durum')) {
            $query->where('durum', $request->input('durum'));
        }

        // Metin araması (kitap başlığı, üye adı veya üye no)
        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->whereHas('kitap', function ($kq) use ($search) {
                    $kq->where('baslik', 'like', "%{$search}%");
                })->orWhereHas('uye', function ($uq) use ($search) {
                    $uq->where('ad_soyad', 'like', "%{$search}%")
                        ->orWhere('uye_no', 'like', "%{$search}%");
                });
            });
        }

        $oduncler = $query->orderBy('id', 'desc')->paginate(8)->withQueryString();

        return view('oduncs.index', compact('oduncler'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $kitaplar = Kitap::where('stok_sayisi', '>', 0)->orderBy('baslik')->get();
        $uyeler = Uye::where('aktif_mi', true)->orderBy('ad_soyad')->get();

        return view('oduncs.create', compact('kitaplar', 'uyeler'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOduncRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['durum'] = 'devam_ediyor';

        DB::transaction(function () use ($validated) {
            Odunc::create($validated);
            // İş Kuralı 1 gereği ödünç verildiğinde stok sayısı 1 eksiltilir
            $kitap = Kitap::findOrFail($validated['kitap_id']);
            $kitap->decrement('stok_sayisi');
        });

        return redirect()->route('oduncs.index')
            ->with('success', 'Ödünç kaydı başarıyla oluşturuldu ve kitap stoku güncellendi.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Odunc $odunc): View
    {
        $odunc->load(['kitap.kategori', 'uye']);

        return view('oduncs.show', compact('odunc'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Odunc $odunc): View
    {
        $kitaplar = Kitap::orderBy('baslik')->get();
        $uyeler = Uye::orderBy('ad_soyad')->get();

        return view('oduncs.edit', compact('odunc', 'kitaplar', 'uyeler'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOduncRequest $request, Odunc $odunc): RedirectResponse
    {
        $validated = $request->validated();
        $eskiDurum = $odunc->durum;
        $yeniDurum = $validated['durum'];

        DB::transaction(function () use ($odunc, $validated, $eskiDurum, $yeniDurum) {
            $odunc->update($validated);

            // Durum iade_edildi'ye döndüyse stoku geri artır
            if ($eskiDurum !== 'iade_edildi' && $yeniDurum === 'iade_edildi') {
                $odunc->kitap()->increment('stok_sayisi');
            }
            // İade edilmiş kayıt yeniden aktif duruma getirildiyse stoku azalt
            elseif ($eskiDurum === 'iade_edildi' && $yeniDurum !== 'iade_edildi') {
                $odunc->kitap()->decrement('stok_sayisi');
            }
        });

        return redirect()->route('oduncs.index')
            ->with('success', 'Ödünç kaydı başarıyla güncellendi.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Odunc $odunc): RedirectResponse
    {
        DB::transaction(function () use ($odunc) {
            // Eğer henüz iade edilmemiş bir kayıt siliniyorsa stoku geri ver
            if ($odunc->durum !== 'iade_edildi') {
                $odunc->kitap()->increment('stok_sayisi');
            }
            $odunc->delete();
        });

        return redirect()->route('oduncs.index')
            ->with('success', 'Ödünç kaydı başarıyla silindi ve stok dengelendi.');
    }

    /**
     * Hızlı iade alma aksiyonu.
     */
    public function iadeEt(Odunc $odunc): RedirectResponse
    {
        if ($odunc->durum === 'iade_edildi') {
            return redirect()->route('oduncs.index')
                ->with('error', 'Bu kitap zaten daha önce iade edilmiştir.');
        }

        DB::transaction(function () use ($odunc) {
            $odunc->update([
                'durum' => 'iade_edildi',
                'iade_tarihi' => Carbon::today()->format('Y-m-d'),
            ]);
            $odunc->kitap()->increment('stok_sayisi');
        });

        return redirect()->route('oduncs.index')
            ->with('success', 'Kitap iade alındı ve stok güncellendi.');
    }
}
