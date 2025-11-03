<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slot extends Model
{
    // ✅ Allow mass assignment for these fields
    protected $fillable = ['slot_number', 'is_occupied'];

    // Relationship with parking records
    public function parkingRecords()
    {
        return $this->hasMany(ParkingRecord::class);
    }
}
