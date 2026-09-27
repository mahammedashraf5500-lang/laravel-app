<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'count',
        'stock',
        'cat_id',
        'sale'
    ];

    function cat() {
        return $this->belongsTo(Cat::class);
    }

    public function images()
    {
        return $this->hasMany(Image::class);
    }
}
