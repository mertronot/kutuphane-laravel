<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    use HasFactory;

    protected $fillable = [
        'ad',
        'aciklama',
    ];

    public function kitaplar(): HasMany
    {
        return $this->hasMany(Kitap::class, 'kategori_id');
    }

    public function kitaps(): HasMany
    {
        return $this->kitaplar();
    }
}
