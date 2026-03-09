<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\LogsAdminActivity;

class Slider extends Model
{
    use HasFactory, LogsAdminActivity;
    

    protected $fillable = [
        'title', 'description', 'image', 'link', 'order', 'status','last_update','btn_text'
    ];
}
