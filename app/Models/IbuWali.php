<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\NilaiTes;

class IbuWali extends Model
{
@@ -46,4 +47,9 @@
    {
        return $this->hasMany(Balita::class);
    }

    public function nilaiTes(): HasMany
    {
        return $this->hasMany(NilaiTes::class);
    }
}