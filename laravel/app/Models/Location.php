<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location_type_id',
        'address',
        'google_maps_link',
    ];

    public function locationType()
    {
        return $this->belongsTo(LocationType::class);
    }
}
