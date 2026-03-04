<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    protected $fillable = [
        'wa_api_url',
        'wa_api_key',
        'wa_sender'
    ];
}