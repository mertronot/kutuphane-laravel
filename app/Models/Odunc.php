<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Odunc extends Model
{
    use HasFactory;

    protected $fillable = [
        'kitap_id',
        'uye_id',
        'odunc_tarihi',
        'son_teslim_tarihi',
        'iade_tarihi',
        'durum',
        'notlar',
    ];

    protected $casts = [
        'odunc_tarihi' => 'date',
        'son_teslim_tarihi' => 'date',
        'iade_tarihi' => 'date',
    ];

    public function kitap(): BelongsTo
    {
        return $this->belongsTo(Kitap::class, 'kitap_id');
    }

    public function uye(): BelongsTo
    {
        return $this->belongsTo(Uye::class, 'uye_id');
    }
}
