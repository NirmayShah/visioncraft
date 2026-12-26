<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $fillable = [
        'user_id', 'label', 'left_eye_os', 'right_eye_od', 'pd',
        'file_path', 'verification_status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'left_eye_os' => 'array',
            'right_eye_od' => 'array',
            'pd' => 'decimal:1',
        ];
    }

    public function user() { return $this->belongsTo(User::class); }
}
