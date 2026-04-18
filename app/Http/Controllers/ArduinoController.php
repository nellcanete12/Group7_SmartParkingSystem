<?php

namespace App\Http\Controllers;

use App\Models\ParkingSlot;
use App\Models\ParkingEvent;
use App\Models\AdminLog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ArduinoController extends Controller
{
    /**
     * Handle sensor data from Arduino
     * Expects: ultrasonic_distance, ir_sensors (array of 4 values)
     */
    public function updateSensorData(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ultrasonic_distance' => 'required|numeric',
            'ir_sensors' => 'required|array|size:4',
            'ir_sensors.*' => 'numeric',
        ]);

        $ultrasonic = $validated['ultrasonic_distance'];
        $irSensors = $validated['ir_sensors'];

        // Gate detection: ultrasonic sensor detects vehicle (distance < 20cm)
        $vehicleDetected = $ultrasonic < 20;
        $gateCommand = $vehicleDetected ? 'OPEN' : 'CLOSE';

        // Process IR sensors for slots 1-4
        for ($i = 0; $i < 4; $i++) {
            $slotNumber = $i + 1;
            $irValue = $irSensors[$i];
            $isOccupied = $irValue > 500; // IR sensor threshold

            $slot = ParkingSlot::where('slot_number', $slotNumber)->first();
            if (!$slot) {
                continue;
            }

            $currentStatus = $slot->status;
            $newStatus = $isOccupied ? 'occupied' : 'available';

            // Log event if status changed
            if ($currentStatus !== $newStatus) {
                $eventType = $isOccupied ? 'entry' : 'exit';
                ParkingEvent::create([
                    'slot_number' => $slotNumber,
                    'event_type' => $eventType,
                    'timestamp' => now(),
                    'sensor_value' => $irValue,
                ]);

                $slot->update(['status' => $newStatus]);
            }
        }

        // Log admin action
        AdminLog::create([
            'admin_id' => 1, // System action
            'action' => 'Arduino Sensor Update',
            'details' => json_encode([
                'ultrasonic' => $ultrasonic,
                'ir_sensors' => $irSensors,
                'gate_command' => $gateCommand,
            ]),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sensor data processed',
            'gate_command' => $gateCommand,
            'servo_angle' => $vehicleDetected ? 90 : 0,
            'parking_status' => $this->getParkingStatus(),
        ]);
    }

    /**
     * Get current parking status
     */
    public function getParkingStatus(): array
    {
        $slots = ParkingSlot::all();
        $occupied = $slots->where('status', 'occupied')->count();
        $available = $slots->where('status', 'available')->count();
        $total = $slots->count();

        return [
            'total_slots' => $total,
            'occupied_slots' => $occupied,
            'available_slots' => $available,
            'occupancy_rate' => $total > 0 ? round(($occupied / $total) * 100, 2) : 0,
            'slots' => $slots->map(fn($slot) => [
                'slot_number' => $slot->slot_number,
                'status' => $slot->status,
            ])->toArray(),
        ];
    }

    /**
     * Get parking status endpoint
     */
    public function getStatus(): JsonResponse
    {
        return response()->json($this->getParkingStatus());
    }
}
