<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cat extends Model
{
    protected $fillable = [ "name" ];



    function products() {
        return $this->hasMany(Product::class);
    }
}
