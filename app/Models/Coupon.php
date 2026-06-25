<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'discount_type', 'discount_value', 'min_order',
        'expires_at', 'usage_limit', 'used_count'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function isActive()
    {
        $now = now();
        $notExpired = is_null($this->expires_at) || $this->expires_at > $now;
        $notLimitReached = is_null($this->usage_limit) || $this->used_count < $this->usage_limit;
        return $notExpired && $notLimitReached;
    }
}
