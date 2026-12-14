<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PopAd extends Model
{
    protected $fillable = [
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
