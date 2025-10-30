<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyType extends Model
{
    use HasFactory;
    protected $fillable = ['type_name', 'type_icon'];

    // Define the one-to-many relationship
    public function properties()
    {
        return $this->hasMany(Property::class, 'property_type_id'); // assuming you have a foreign key in the properties table
    
    }
}
