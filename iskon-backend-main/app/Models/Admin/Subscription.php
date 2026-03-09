<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Concerns\LogsAdminActivity;

class Subscription extends Model
{
    use SoftDeletes, LogsAdminActivity;
    
    protected $fillable = [
        'id', 'name', 'status',
        'mrp',
        'price',
        'monthly_price',
        'duration_days',
		'allow_member',
        'items',
        'is_lifetime',
        'last_update',
        'display_order'
    ];

}
