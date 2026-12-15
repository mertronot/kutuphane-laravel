<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKategoriRequest;
use App\Http\Requests\UpdateKategoriRequest;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Kategori::withCount('kitaplar');

        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where('ad', 'like', "%{$search}%");
        }

        $kategoriler = $query->orderBy('ad')->paginate(8)->withQueryString();

        return view('kategoris.index', compact('kategoriler'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('kategoris.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreKategoriRequest $request): RedirectResponse
    {
        $kategori = Kategori::create($request->validated());

        return redirect()->route('kategoris.index')
            ->with('success', "“{$kategori->ad}” adlı kategori başarıyla oluşturuldu.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Kategori $kategori): View
    {
        $kategori->load('kitaplar');

        return view('kategoris.show', compact('kategori'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kategori $kategori): View
    {
        return view('kategoris.edit', compact('kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateKategoriRequest $request, Kategori $kategori): RedirectResponse
    {
        $kategori->update($request->validated());

        return redirect()->route('kategoris.index')
            ->with('success', "“{$kategori->ad}” adlı kategori başarıyla güncellendi.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kategori $kategori): RedirectResponse
    {
        // Bilinçli kısıtlama: İçinde kitap olan kategori silinemez
        if ($kategori->kitaplar()->exists()) {
            return redirect()->route('kategoris.index')
                ->with('error', 'Bu kategori altında envantere kayıtlı kitaplar bulunmaktadır; silinemez.');
        }

        $ad = $kategori->ad;
        $kategori->delete();

        return redirect()->route('kategoris.index')
            ->with('success', "“{$ad}” adlı kategori başarıyla silindi.");
    }
}
