<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Payment extends Model
{
    protected $fillable = [
        'tenant_id',
        'house_id',
        'amount',
        'transaction_code',
        'phone_number',
        'status',
        'payment_date',
        'rent_month',
        'payment_type',
        'payment_method',
        'cash_request_id',
        'receipt_number',
        'collected_by',
        'payment_note',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'rent_month' => 'date',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function house()
    {
        return $this->belongsTo(House::class);
    }

    // Generate unique cash request ID
    public static function generateCashRequestId()
    {
        return 'PAY-' . now()->format('Y-m-d') . '-' . strtoupper(substr(uniqid(), -4));
    }

    // Generate unique receipt number
    public static function generateReceiptNumber()
    {
        return 'RCPT-' . now()->format('Y-m-d') . '-' . strtoupper(substr(uniqid(), -4));
    }
}