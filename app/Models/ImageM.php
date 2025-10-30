<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImageM extends Model
{
    use HasFactory;
       // تعطيل timestamps
       public $timestamps = false; // تعطيل خاصية timestamps

       protected $fillable = [
           'property_id',
           'path',
       ];
   
       public function property()
       {
           return $this->belongsTo(Property::class,'property_id');
       }
}
