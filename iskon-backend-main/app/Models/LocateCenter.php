<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocateCenter extends Model
{
    use HasFactory;

     protected $fillable = [
        'name',
        'address',
        'map_path',
        'phone',
        'state',
        'city',
        'time_from',
        'time_to',
        'facilities',
        'status',
        'image'
    ];

    protected $casts = [
        'facilities' => 'array'  // ✅ JSON ko automatically array banayega
    ];

    public function facilities()
    {
        return $this->belongsToMany(Facility::class);
    }
}
