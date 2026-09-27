<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

// use Illuminate\Database\Eloquent\Model;

class Admin extends Authenticatable
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'city',
        'gender',
        'img'
    ];

    protected $hidden = [
    'password',
];

    public function casts()
    {
        return[
            'password' => 'hashed',
        ];
    }

}
