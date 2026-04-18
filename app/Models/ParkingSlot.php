<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'slot_number',
        'status',
        'last_updated',
    ];

    protected $casts = [
        'last_updated' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get all parking events for this slot
     */
    public function events()
    {
        return $this->hasMany(ParkingEvent::class, 'slot_number', 'slot_number');
    }

    /**
     * Check if slot is occupied
     */
    public function isOccupied(): bool
    {
        return $this->status === 'occupied';
    }

    /**
     * Mark slot as occupied
     */
    public function markOccupied(): void
    {
        $this->update(['status' => 'occupied']);
    }

    /**
     * Mark slot as available
     */
    public function markAvailable(): void
    {
        $this->update(['status' => 'available']);
    }
}
