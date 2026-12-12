<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Trade extends Model
{
    protected $fillable = ['tanggal', 'pair', 'hasil', 'catatan', 'funded_account_id'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'hasil' => 'float',
        ];
    }

    public function fundedAccount(): BelongsTo
    {
        return $this->belongsTo(FundedAccount::class);
    }
}