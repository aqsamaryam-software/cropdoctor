<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disease extends Model
{
    protected $fillable = [
        'name',
        'crop_type',
        'description',
        'solution',
        'severity',
        'prevention',
    ];
}
