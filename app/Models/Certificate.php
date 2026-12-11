<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = ['judul', 'penerbit', 'tanggal', 'tautan', 'gambar'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }
}