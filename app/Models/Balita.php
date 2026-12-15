<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Balita extends Model
{
@@ -40,4 +42,30 @@
    {
        return $this->belongsTo(Kelas::class);
    }

    public function pengukuran(): HasMany
    {
        return $this->hasMany(Pengukuran::class);
    }

    public function pengukuranTerakhir(): HasOne
    {
        return $this->hasOne(Pengukuran::class)->latestOfMany('tanggal');
    }

    public function umurBulan(): int
    {
        return $this->tanggal_lahir
            ? (int) $this->tanggal_lahir->diffInMonths(now())
            : 0;
    }

    public function jenisKelaminLabel(): string
    {
        return match ($this->jenis_kelamin) {
            'L' => 'Laki-laki',
            'P' => 'Perempuan',
            default => 'Tidak diketahui',
        };
    }
}