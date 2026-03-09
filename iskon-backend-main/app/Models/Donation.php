<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\LogsAdminActivity;
class Donation extends Model
{
      use HasFactory, LogsAdminActivity;
    protected $casts = [
    'paid_date' => 'datetime', // 👈 this is required!
];
    protected $fillable = [
        'user_id',
        'full_name',
        'email',
        'phone',
        'donation_amount',
        'donation_type',
        'purpose',
		'payment_status', 
        'transaction_id', 
        'paid_date',   
		'payload',
        'last_update'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getBalanceAmountAttribute()
    {
        $donation = (float) $this->donation_amount;
        $paid = (float) ($this->paid_amount ?? 0);
        return $donation - $paid;
    }
}
