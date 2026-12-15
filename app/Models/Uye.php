<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Uye extends Model
{
    use HasFactory;

    protected $fillable = [
        'ad_soyad',
        'eposta',
        'telefon',
        'uye_no',
        'aktif_mi',
    ];

    protected $casts = [
        'aktif_mi' => 'boolean',
    ];

    public function oduncler(): HasMany
    {
        return $this->hasMany(Odunc::class, 'uye_id');
    }

    public function oduncs(): HasMany
    {
        return $this->oduncler();
    }

    public function kitaplar(): BelongsToMany
    {
        return $this->belongsToMany(Kitap::class, 'oduncs', 'uye_id', 'kitap_id')
            ->withPivot(['odunc_tarihi', 'son_teslim_tarihi', 'iade_tarihi', 'durum'])
            ->withTimestamps();
    }
}
