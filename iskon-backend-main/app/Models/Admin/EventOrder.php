<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\LogsAdminActivity;

class EventOrder extends Model
{
    use HasFactory, LogsAdminActivity;

    protected $fillable = [
        'event_id','user_id','qty','ticket_price','amount','currency',
        'status','paypal_order_id','paypal_capture_id','card_number','check_number','payment_gateway',
        'paypal_payload','admin_notes','purchased_at',

        'check_date',
        'check_amount',
        'toward_membership',
        'toward_donation',
        'toward_store',
        'miscellaneous',

        'card_amount',
        'cash_amount',

        'last_update'
    ];
	
	 protected $casts = ['paypal_payload'=>'array'];

    public function event()  { return $this->belongsTo(Event::class); }
    public function user()   { return $this->belongsTo(\App\Models\User::class); }
}
