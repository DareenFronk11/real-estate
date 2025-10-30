<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;
    public $timestamps = false; // تعطيل خاصية timestamps

    protected $fillable = [
        'user_id',
        'property_id',
        'comment',
        'rating',
        'review_date',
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
