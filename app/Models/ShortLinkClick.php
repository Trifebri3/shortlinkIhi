<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShortLinkClick extends Model
{
    protected $table = 'short_link_clicks';
    
    public $timestamps = false;

    protected $fillable = [
        'short_link_id',
        'ip_address',
        'user_agent',
        'referer',
        'created_at',
    ];

    public function shortLink()
    {
        return $this->belongsTo(ShortLink::class, 'short_link_id');
    }
}
