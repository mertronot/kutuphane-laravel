<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKitapRequest;
use App\Http\Requests\UpdateKitapRequest;
use App\Models\Kategori;
use App\Models\Kitap;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KitapController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Kitap::with('kategori');

        // Arama filtresi (başlık, yazar veya ISBN)
        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('baslik', 'like', "%{$search}%")
                    ->orWhere('yazar', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        // Kategori filtresi
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->input('kategori_id'));
        }

        $kitaplar = $query->orderBy('id', 'desc')->paginate(8)->withQueryString();
        $kategoriler = Kategori::orderBy('ad')->get();

        return view('kitaps.index', compact('kitaplar', 'kategoriler'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $kategoriler = Kategori::orderBy('ad')->get();

        return view('kitaps.create', compact('kategoriler'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreKitapRequest $request): RedirectResponse
    {
        $kitap = Kitap::create($request->validated());

        return redirect()->route('kitaps.index')
            ->with('success', "“{$kitap->baslik}” adlı kitap başarıyla envantere eklendi.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Kitap $kitap): View
    {
        $kitap->load(['kategori', 'oduncler.uye']);

        return view('kitaps.show', compact('kitap'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kitap $kitap): View
    {
        $kategoriler = Kategori::orderBy('ad')->get();

        return view('kitaps.edit', compact('kitap', 'kategoriler'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateKitapRequest $request, Kitap $kitap): RedirectResponse
    {
        $kitap->update($request->validated());

        return redirect()->route('kitaps.index')
            ->with('success', "“{$kitap->baslik}” adlı kitap bilgileri başarıyla güncellendi.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kitap $kitap): RedirectResponse
    {
        // Bilinçli kısıtlama: Aktif ödüncü olan kitap silinemez
        $aktifOduncVar = $kitap->oduncler()
            ->whereIn('durum', ['devam_ediyor', 'gecikmis'])
            ->exists();

        if ($aktifOduncVar) {
            return redirect()->route('kitaps.index')
                ->with('error', 'Bu kitap şu anda bir üyede aktif ödünçtedir; iade edilmeden silinemez.');
        }

        $baslik = $kitap->baslik;
        $kitap->delete();

        return redirect()->route('kitaps.index')
            ->with('success', "“{$baslik}” adlı kitap başarıyla silindi.");
    }
}
