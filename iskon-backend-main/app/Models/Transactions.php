<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\LogsAdminActivity;

class Transactions extends Model
{
    use HasFactory, LogsAdminActivity;

    protected $table = 'transactions';

    protected $fillable = [
        'user_id',
        'order_id',
        'payment_gateway',
        'paypal_order_id',
        'transaction_id',
        'card_number',
        'check_number',
        'by_admin',
        'amount',
        'status',
        'admin_notes',
        'currency',
        'paid_at',

        
        'check_date',
        'check_amount',
        'toward_membership',
        'toward_donation',
        'toward_event',
        'miscellaneous',

        'card_amount',
        'cash_amount',

        'last_update',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
	
	public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id');
    }
}
