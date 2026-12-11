<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    protected $fillable = [
        'username', 'niche', 'deskripsi', 'pengikut', 'mengikuti',
        'postingan', 'harga_usd', 'avatar', 'status',
    ];

    protected function linkInstagram(): Attribute
    {
        return Attribute::get(fn () => 'https://www.instagram.com/' . $this->username . '/');
    }
}