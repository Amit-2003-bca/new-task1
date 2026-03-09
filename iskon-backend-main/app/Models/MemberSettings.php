<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberSettings extends Model
{
    use HasFactory;
     protected $fillable = [
        'user_id',
        'general_notices',
        'event_reminders',
        'newsletters',
        'surname_inquiries	',
        'show_name',
        'address',
        'telephone',
        'email_address',
        'website',
        'photo',
    ];
	
	public function user()
	{
		return $this->belongsTo(User::class);
	}
}
