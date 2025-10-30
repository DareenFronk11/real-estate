<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    // تعطيل خاصية timestamps
    public $timestamps = false;

    // تحديد الحقول القابلة للتعبئة (fillable)
    protected $fillable = [
        'region',
        'city_name',
        'country',
        'state',
    ];

    // Define the one-to-many relationship
    public function property()
    {
        return $this->hasMany(Property::class, 'city_id');
    }
}
