<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['name', 'products', 'products_count'];

    protected function casts(): array
    {
        return [
            'products_count' => 'integer',
        ];
    }
}
