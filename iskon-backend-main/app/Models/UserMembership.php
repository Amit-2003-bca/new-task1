<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\Concerns\LogsAdminActivity;

class UserMembership extends Model
{
    use HasFactory, LogsAdminActivity;

    protected $fillable = [
        'user_id',
        'membership_plan_id',
        'membership_number',
        'start_date',
        'end_date',
		'grace_end_date',
        'renewal_date',
		'type',
        'payment_type',
		'used_slots',
        'notified_30days_at',
        'notified_7days_at',
        'notified_grace_at',
        'status',
        'last_update_renewal_date',
        'last_update_renew_membership',
        'last_update_membership',
        'last_update',
        'joining_date',
        'is_deceased'
    ];

    // public function users()
    // {
    //     return $this->hasMany(UserMembership::class);
    // }

    public function plan()
    {
        return $this->belongsTo(\App\Models\Admin\Subscription::class, 'membership_plan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
	
	public function isStillActiveWithGrace()
    {
        return now()->lessThanOrEqualTo($this->grace_end_date);
    }

    public function paymentHistories()
    {
        return $this->hasMany(PaymentHistory::class, 'user_id', 'user_id');
        // return $this->hasMany(PaymentHistory::class, 'user_id', 'user_id')
        //     ->whereColumn('payment_histories.membership_plan_id', 'user_memberships.membership_plan_id');
    }

    public function getPlanStatusAttribute()
{
    $today = Carbon::today();

    // Lifetime plan
    if ($this->plan && $this->plan->is_lifetime) {
        return 'Lifetime';
    }

    if (!$this->end_date) {
        return '';
    }

    $endDate = Carbon::parse($this->end_date);

    $graceEndDate = $this->grace_end_date
        ? Carbon::parse($this->grace_end_date)
        : $endDate->copy()->addDays(30);

    if ($endDate->gte($today)) {
        return 'Active';
    }

    if ($endDate->lt($today) && $graceEndDate->gte($today)) {
        return 'Grace';
    }

    return 'Expired';
}

}
