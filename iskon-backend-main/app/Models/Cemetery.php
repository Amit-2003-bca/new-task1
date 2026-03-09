<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\LogsAdminActivity;

class Cemetery extends Model
{
    use HasFactory, LogsAdminActivity;
     protected $fillable = ['county_id', 'name','short_description', 'description', 'people_data','last_update'];

      protected $casts = [
        'people_data' => 'array',
    ];

    public function county()
    {
        return $this->belongsTo(County::class);
    }
}
