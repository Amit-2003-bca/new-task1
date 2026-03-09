<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AltContactInfo extends Model
{
    use HasFactory;
	protected $fillable = [
        'user_id',
       	'seasonal',
		'address',
        'address2',
		'phone',
        'intl_phone',
        'city',
        'email',
        'state',
		'country',
        'from_year',
        'to_year',
        'from_day_month',
        'to_day_month',
		'preferred',
		'postal_code',
       
    ];
	
	public function user()
	{
		return $this->belongsTo(User::class);
	}

}
