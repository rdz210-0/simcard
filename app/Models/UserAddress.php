<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    protected $fillable = [
        'user_id',
        'label',
        'receiver_name',
        'receiver_phone',
        'province',
        'city',
        'district',
        'postal_code',
        'full_address',
        'is_default',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
