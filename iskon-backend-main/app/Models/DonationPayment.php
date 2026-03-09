<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class DonationPayment extends Model
{
     use HasFactory;
	protected $fillable = [
        'user_id',
        'transaction_id',
        'amount',
        'status',
        'payment_method',
        'payload',
        
    ];
}
