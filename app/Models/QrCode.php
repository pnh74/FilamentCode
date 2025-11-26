<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrCode extends Model
{
    protected $fillable = [
        'code',
        'target_url',
        'image_path',
    ];

    public function scans()
    {
        return $this->hasMany(QrCodeScan::class);
    }

    public function rules()
    {
        return $this->hasMany(QrCodeRule::class);
    }
}
