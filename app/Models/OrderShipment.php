<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderShipment extends Model
{
    protected $table = 'order_shipments';
    protected $fillable = [
        'order_id',
        'courier',
        'service',
        'etd',
        'cost',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
