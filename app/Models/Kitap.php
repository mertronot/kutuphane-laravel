<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kitap extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_id',
        'baslik',
        'yazar',
        'isbn',
        'sayfa_sayisi',
        'stok_sayisi',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function oduncler(): HasMany
    {
        return $this->hasMany(Odunc::class, 'kitap_id');
    }

    public function oduncs(): HasMany
    {
        return $this->oduncler();
    }

    public function uyeler(): BelongsToMany
    {
        return $this->belongsToMany(Uye::class, 'oduncs', 'kitap_id', 'uye_id')
            ->withPivot(['odunc_tarihi', 'son_teslim_tarihi', 'iade_tarihi', 'durum'])
            ->withTimestamps();
    }
}
