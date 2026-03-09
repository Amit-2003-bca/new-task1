<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\LogsAdminActivity;

class Business extends Model
{
    use HasFactory, LogsAdminActivity;
    protected $fillable = ['title', 'category_id', 'slug', 'link','description','is_active','seo_title','seo_description','last_update'];
	
	public function category()
	{
		return $this->belongsTo(BusinessCategory::class, 'category_id');
	}
}
