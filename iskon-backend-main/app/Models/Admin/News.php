<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'description',
        'featured_image',
        'images',
        'author_name',
        'category_ids',
        'date',
        'seo_title',
        'seo_description',
        'is_active',
        'is_delete',
    ];

    protected $casts = [
        'category_ids' => 'array',
        'images' => 'array',
    ];

 

}
