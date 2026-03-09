<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\LogsAdminActivity;

class County extends Model
{
   use HasFactory, LogsAdminActivity;
    protected $fillable = ['name','last_update'];
}
