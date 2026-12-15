<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUyeRequest;
use App\Http\Requests\UpdateUyeRequest;
use App\Models\Uye;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UyeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Uye::withCount(['oduncler as aktif_odunc_sayisi' => function ($q) {
            $q->whereNull('iade_tarihi')->whereIn('durum', ['devam_ediyor', 'gecikmis']);
        }]);

        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('ad_soyad', 'like', "%{$search}%")
                    ->orWhere('uye_no', 'like', "%{$search}%")
                    ->orWhere('eposta', 'like', "%{$search}%");
            });
        }

        $uyeler = $query->orderBy('ad_soyad')->paginate(8)->withQueryString();

        return view('uyes.index', compact('uyeler'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('uyes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUyeRequest $request): RedirectResponse
    {
        $uye = Uye::create($request->validated());

        return redirect()->route('uyes.index')
            ->with('success', "“{$uye->ad_soyad}” adlı üye başarıyla kaydedildi.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Uye $uye): View
    {
        $uye->load(['oduncler.kitap']);

        return view('uyes.show', compact('uye'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Uye $uye): View
    {
        return view('uyes.edit', compact('uye'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUyeRequest $request, Uye $uye): RedirectResponse
    {
        $uye->update($request->validated());

        return redirect()->route('uyes.index')
            ->with('success', "“{$uye->ad_soyad}” adlı üyenin bilgileri başarıyla güncellendi.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Uye $uye): RedirectResponse
    {
        // Bilinçli kısıtlama: Aktif veya gecikmiş ödüncü olan üye silinemez
        $aktifOduncVar = $uye->oduncler()
            ->whereIn('durum', ['devam_ediyor', 'gecikmis'])
            ->exists();

        if ($aktifOduncVar) {
            return redirect()->route('uyes.index')
                ->with('error', 'Bu üyenin üzerinde henüz teslim edilmemiş ödünç kitap bulunmaktadır; silinemez.');
        }

        $ad = $uye->ad_soyad;
        $uye->delete();

        return redirect()->route('uyes.index')
            ->with('success', "“{$ad}” adlı üye başarıyla silindi.");
    }
}
