<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopProfile extends Model
{
    protected $fillable = [
        'shop_name', 'description', 'address', 'opening_hours',
        'instagram', 'tiktok', 'whatsapp', 'logo',
        'is_open',
    ];
}
