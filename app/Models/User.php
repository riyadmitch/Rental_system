<?php
namespace App\Models;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'national_id',
        'phone_number',
        'property_name',
        'subscription_status',
        'subscription_expires_at',
        'subscription_plan',
        'subscription_transaction_code',
        'is_active',
        'otp_code',
        'otp_expires_at',
    ];
    protected $hidden = [
        'password',
        'remember_token',
        'otp_code',
    ];
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'subscription_expires_at' => 'date',
            'is_active' => 'boolean',
            'otp_expires_at' => 'datetime',
        ];
    }
    public function isSuperAdmin() { return $this->role === 'super_admin'; }
    public function isOwner() { return $this->role === 'owner'; }
    public function isCaretaker() { return $this->role === 'caretaker'; }
    public function isTenant() { return $this->role === 'tenant'; }

    public function hasVerifiedEmail()
    {
        if ($this->role !== 'owner') return true;
        return !is_null($this->email_verified_at);
    }

    public function isSubscriptionActive()
    {
        if ($this->subscription_status === 'suspended') return false;
        if ($this->subscription_expires_at && $this->subscription_expires_at->isPast()) return false;
        return true;
    }

    public function properties()
    {
        return $this->hasMany(Property::class);
    }

    public function tenant()
    {
        return $this->hasOne(Tenant::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function managedProperty()
    {
        return Property::where('name', $this->property_name)->first();
    }
}