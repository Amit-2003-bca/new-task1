<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surname extends Model
{
    use HasFactory;
     protected $fillable = [
        'user_id',
        'surname',
        'city',
        'county',
        'state',
        'country',
        'start_year',
        'end_year',
        'alt_spelling',
        'commant',
    ];

    public function user()
	{
		return $this->belongsTo(User::class);
	}
}
