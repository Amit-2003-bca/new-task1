<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembershipHistory extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_membership_id',
        'user_id',
        'membership_plan_id',
        'start_date',
        'end_date',
		'grace_end_date',
        'status',
    ];
}
