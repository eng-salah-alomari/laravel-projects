<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name', 'site_tagline', 'contact_email', 'contact_phone', 'footer_text',
    ];
}