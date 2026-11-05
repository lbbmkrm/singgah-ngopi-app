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

    public function tiktokProfileUrl(): ?string
    {
        $value = trim($this->tiktok ?? '');

        if ($value === '') {
            return null;
        }

        if (preg_match('~^(?:https?://)?(?:www\.)?tiktok\.com/@?([A-Za-z0-9._]+)(?:[/?#]|$)~i', $value, $matches)) {
            $username = $matches[1];
        } else {
            $username = ltrim($value, '@');

            if (! preg_match('/^[A-Za-z0-9._]+$/', $username)) {
                return null;
            }
        }

        return 'https://www.tiktok.com/@'.$username;
    }
}
