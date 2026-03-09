<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\LogsAdminActivity;
use Carbon\Carbon;

class Event extends Model
{
    use HasFactory, LogsAdminActivity;

    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'description',
        'images',
        'number_of_tickets',
        'ticket_price',
		'user_price',
		'member_price',
        'location_iframe',
        'location',
        'category_ids',
        'date',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'user_price',
        'member_price',
        'seo_title',
        'seo_description',
        'single_day',
        'all_day',
        'is_active',
        'is_delete',
        'last_update'
    ];

    protected $casts = [
        'category_ids' => 'array',
        'images' => 'array',
    ];

    public function eventType() {
        return $this->hasMany('App\Models\Admin\EventType', 'event_id');
    }
	
	public function ticketsSold()
	{
		return $this->hasMany(EventOrder::class)->where('status', ['paid'])->sum('qty');
	}

	public function getTicketsRemainingAttribute()
	{
		return max(0, $this->number_of_tickets - $this->ticketsSold());
	}
	
	public function getPriceForUser($user)
	{
		if ($user && $user->isMember()) {
			return $this->member_price ?? $this->user_price;
		}
		return $this->user_price;
	}
	

   public function scopeUpcoming($query)
{
    $today = Carbon::now('America/New_York')->toDateString();

    return $query->where(function ($q) use ($today) {

        // ✅ Single-day events (date based)
        $q->where(function ($q1) use ($today) {
            $q1->where('single_day', '1')
               ->whereNotNull('date')
               ->whereDate('date', '>=', $today);
        })

        // ✅ Multi-day events (start_date based)
        ->orWhere(function ($q2) use ($today) {
            $q2->where('single_day', '0')
               ->whereNotNull('start_date')
               ->whereDate('start_date', '>=', $today);
        });

    });
}

}
