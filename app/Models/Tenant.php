<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Tenant extends Model
{
    protected $fillable = [
        'user_id',
        'house_id',
        'national_id',
        'phone_number',
        'move_in_date',
        'status',
        'vacate_date',
        'vacate_notice_sent',
        'deposit_amount',
        'deposit_status',
        'deposit_refund_amount',
        'deposit_refund_reason',
        'deposit_paid_at',
        'deposit_refunded_at',
    ];

    protected $casts = [
        'deposit_paid_at' => 'datetime',
        'deposit_refunded_at' => 'datetime',
        'vacate_notice_sent' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function house()
    {
        return $this->belongsTo(House::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}