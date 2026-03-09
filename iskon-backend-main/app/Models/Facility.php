<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'status',
    ];

    public function locateCenters()
    {
        return $this->belongsToMany(LocateCenter::class);
    }
}
