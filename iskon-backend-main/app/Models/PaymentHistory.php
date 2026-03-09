<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\LogsAdminActivity;

class PaymentHistory extends Model
{
    use HasFactory, LogsAdminActivity;
    protected $fillable = [
        'user_id',
        'membership_plan_id',
        'payment_gateway',
        'paypal_order_id',
        'transaction_id',
        'check_number',
        'card_number',
        'card_amount',
        'cash_amount',
        'amount',
        'check_date',
        'check_amount',
        'toward_donation',
        'toward_event',
        'toward_store',
        'miscellaneous',
        'currency',
        'status',
        'notes',
        'paid_at',
        'last_update'
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(\App\Models\Admin\Subscription::class, 'membership_plan_id');
    }

    public function member_user()
    {
        return $this->belongsTo(UserMembership::class,'user_id','user_id');
    }
}
