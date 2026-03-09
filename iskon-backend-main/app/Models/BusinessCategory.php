<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\LogsAdminActivity;

class BusinessCategory extends Model
{
    use HasFactory, LogsAdminActivity;
    protected $fillable = ['name', 'slug', 'is_active','seo_title','seo_description','last_update'];
	
	public function businesses()
	{
		return $this->hasMany(Business::class, 'category_id');
	}
}
