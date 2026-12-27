<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'full_name', 'email', 'job_title', 'phone', 'location',
        'bio', 'avatar', 'cv_file', 'is_available_for_hire',
    ];

    protected function casts(): array
    {
        return ['is_available_for_hire' => 'boolean'];
    }
}