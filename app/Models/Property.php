<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;
// تعطيل timestamps
public $timestamps = false; // أو true إذا كنت ترغب في استخدام timestamps

protected $fillable = [
    'address',
    'price',
    'description',
    'number_of_livingroom',
    'number_of_badroom',
    'number_of_kitchen',
    'user_id',
    'city_id',
    'property_type_id',
];

 // Define the relationship with City
 public function propertyType()
 {
     return $this->belongsTo(PropertyType::class,'property_type_id');
 }

 public function city()
 {
     return $this->belongsTo(City::class,'city_id');
 }

 public function images()
 {
     return $this->hasMany(ImageM::class,'property_id');
 }

 public function favorites()
 {
     return $this->hasMany(Favorite::class,'property_id');
 }

 public function transactions()
 {
     return $this->hasMany(Transaction::class,'property_id');
 }

 public function reviews()
{
    return $this->hasMany(Review::class,'property_id');
}


}


