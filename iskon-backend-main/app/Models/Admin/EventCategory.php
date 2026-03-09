<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\LogsAdminActivity;

class EventCategory extends Model
{
    use HasFactory, LogsAdminActivity;

    protected $fillable = [
        'name',
        'image',
        'seo_title',
        'seo_description',
        'is_active',
        'slug',
        'is_delete',
        'last_update'
    ];

   

}
