<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trade extends Model
{
    protected $fillable = ['tanggal', 'pair', 'hasil', 'catatan'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }
}