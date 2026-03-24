<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class House extends Model
{
    protected $fillable = [
        'property_id',
        'house_number',
        'rent_amount',
        'deposit_amount',
        'status'
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function tenant()
    {
        return $this->hasOne(Tenant::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}