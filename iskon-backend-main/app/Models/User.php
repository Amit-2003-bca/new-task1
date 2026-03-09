<?php

namespace App\Models;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Notifications\CustomResetPassword;






class User extends Authenticatable implements JWTSubject {
    use  HasFactory, Notifiable, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    
protected $fillable = [
    'prefix', 'preferred_name', 'middle', 'maiden_name', 'use_maiden',
    'suffix', 'dob', 'address2', 'postal_code', 'cell_phone',
    'int_phone', 'preferred', 'website', 'full_name', 'last_name', 'company',
    'username', 'mobile_number', 'state', 'city',
   'email', 'avatar','address','country','last_login_at','admin_notes','last_updated_by','last_updated_at','created_at','no_of_login',
    'user_type','status','password','dobMonth','dobYear','last_update_notes','last_update_password','last_update','parent_user_id'
];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getJWTIdentifier() {
        return $this->getKey();
    }

    public function getJWTCustomClaims() {
        return [];
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }


    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getAvatarAttribute($value) {
        return $value ? asset('backend/admin/images/users/avatar/' . $value) : "";
    }

    public function memberships()
    {
        return $this->hasMany(UserMembership::class);
    }
	
	public function activeMembership() {
    return $this->memberships()
        ->whereDate('start_date', '<=', now())
        ->whereDate('grace_end_date', '>=', now())
        ->latest('start_date')
        ->first();
}
	
	public function isMember()
{
    $membership = $this->memberships()
        ->where('status', 'active')
        ->orderByDesc('start_date')
        ->first();

    if (!$membership) {
        return false;
    }

    // Lifetime membership check
    if (is_null($membership->end_date) && is_null($membership->grace_end_date)) {
        return true;
    }

    $now = now();

    // Regular membership validity check
    return (
        ($membership->end_date && $now->lessThanOrEqualTo($membership->end_date)) ||
        ($membership->grace_end_date && $now->lessThanOrEqualTo($membership->grace_end_date))
    );
}

	public function eventOrder() {
   		 return $this->hasMany(EventOrder::class);
	} 
		
	public function altContactInfos()
	{
		return $this->hasMany(AltContactInfo::class);
        //return $this->belongsTo(AltContactInfo::class, 'user_id');
	}
	
	public function surnames()
	{
		return $this->hasMany(Surname::class);
	}
	
	public function memberSettings()
    {
        return $this->hasMany(MemberSettings::class);
    }
	
	public function familyMembers()
	{
		return $this->hasMany(User::class, 'parent_user_id');
	}
	
	public function hasValidMembership()
	{
		$membership = $this->activeMembership();

		return $membership && now()->lessThanOrEqualTo($membership->grace_end_date);
	}
	
	public function parentUser()
	{
		return $this->belongsTo(User::class, 'parent_user_id');
	}

    public function secondaryUsers()
    {
        return $this->hasMany(User::class, 'parent_user_id');
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPassword($token));
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function eventOrders()
    {
        return $this->hasMany(EventOrder::class, 'user_id');
    }

   public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->useLogName('admin')
        ->logAll()
        ->logOnlyDirty();
}

public function donations()
    {
        return $this->hasMany(Donation::class, 'user_id');
    }
}
