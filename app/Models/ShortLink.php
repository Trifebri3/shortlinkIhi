<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShortLink extends Model
{
    // Tambahkan baris ini:
protected $table = 'short_links';

    protected $fillable = [
        'brand_prefix',
        'slug',
        'original_url',
        'qr_code',
        'clicks'
    ];

    public function clicksLog()
    {
        return $this->hasMany(ShortLinkClick::class, 'short_link_id');
    }
}
