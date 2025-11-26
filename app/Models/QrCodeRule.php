<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrCodeRule extends Model
{
    protected $fillable = [
        'qr_code_id',
        'type',
        'value',
        'redirect_url',
    ];
}
