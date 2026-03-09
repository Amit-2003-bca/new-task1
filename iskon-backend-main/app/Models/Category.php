<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\LogsAdminActivity;

class Category extends Model
{
     use HasFactory, LogsAdminActivity;
    protected $fillable = ['name', 'slug', 'icon','last_update'];
}
