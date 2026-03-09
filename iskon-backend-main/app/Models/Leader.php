<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Leader extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'designation',
        'short_intro',
        'biography',
        'profile_image',
        'status',
        'position_order',
        
    ];
}
