<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ParkingRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'slot_id',
        'entry_time',
        'exit_time',
        'fee', // make sure fee column exists in your migration
    ];

    // ✅ Cast dates to Carbon instances
    protected $casts = [
        'entry_time' => 'datetime',
        'exit_time' => 'datetime',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function slot()
    {
        return $this->belongsTo(Slot::class);
    }
}
