<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'slot_number',
        'event_type',
        'timestamp',
        'sensor_value',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the parking slot for this event
     */
    public function slot()
    {
        return $this->belongsTo(ParkingSlot::class, 'slot_number', 'slot_number');
    }
}
