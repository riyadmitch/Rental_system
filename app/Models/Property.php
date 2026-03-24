<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = ['user_id', 'name', 'location', 'pochi_number'];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function houses()
    {
        return $this->hasMany(House::class);
    }
}