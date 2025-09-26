<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Weight extends Model
{
    protected $fillable = ['factor', 'weight'];

    protected $casts = [
        'weight' => 'float',
    ];
}
