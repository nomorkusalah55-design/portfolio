<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FundedAccount extends Model
{
    public const FASE = [
        'phase1' => 'Phase 1',
        'phase2' => 'Phase 2',
        'funded' => 'Funded',
    ];

    public const STATUS = [
        'aktif' => 'Aktif',
        'lulus' => 'Lulus',
        'gagal' => 'Gagal',
    ];

    protected $fillable = ['nama', 'fase', 'ukuran', 'status'];

    protected function casts(): array
    {
        return [
            'ukuran' => 'float',
        ];
    }

    public function trades(): HasMany
    {
        return $this->hasMany(Trade::class);
    }
}