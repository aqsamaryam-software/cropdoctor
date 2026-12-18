<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scan extends Model
{
    protected $fillable = [
        'user_id',
        'image_path',
        'disease_name',
        'solution',
        'confidence',
        'crop_type',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}