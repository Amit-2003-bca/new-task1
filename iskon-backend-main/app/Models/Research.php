<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\LogsAdminActivity;

class Research extends Model
{
    use HasFactory, LogsAdminActivity;

    protected $fillable = ['title','link','description','last_update','status'];
}
