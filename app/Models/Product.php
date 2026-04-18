<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'code',
        'name',
        'category_id',
        'description',
        'stock',
        'price',
        'unit',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function incomingGoods(): HasMany
    {
        return $this->hasMany(IncomingGood::class);
    }

    public function outgoingGoods(): HasMany
    {
        return $this->hasMany(OutgoingGood::class);
    }
}
