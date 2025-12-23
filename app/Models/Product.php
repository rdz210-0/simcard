<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'operator',
        'description',
        'base_price',
        'weight_grams',
        'stock',
        'is_active',
        'min_order_default',
        'thumbnail_media_id',
    ];


    public function media()
    {
        return $this->hasMany(ProductMedia::class)
            ->orderBy('sort_order');
    }

    // Thumbnail utama produk
    public function thumbnail()
    {
        return $this->belongsTo(ProductMedia::class, 'thumbnail_media_id');
    }
}
