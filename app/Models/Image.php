<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = [
        'product_id',
        'img',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public static function deleteFiles(int $productId)
    {
        $images = Image::where('product_id', $productId)->pluck('img');
        foreach ($images as $img) {
            unlink(storage_path('app/public/' . $img));
        }
        Image::where('product_id', $productId)->delete();
    }
}
