<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LensPackage extends Model
{
    protected $fillable = ['name', 'code', 'description', 'price', 'requires_prescription', 'is_active'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'requires_prescription' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
