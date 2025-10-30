<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    protected $fillable = [
        'transaction_date',
        'transaction_type',
        'transaction_status',
        'final_price',
        'user_id',
        'property_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function property()
    {
        return $this->belongsTo(Property::class,'property_id');
    }
}
