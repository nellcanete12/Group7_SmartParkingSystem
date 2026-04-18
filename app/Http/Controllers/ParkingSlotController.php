<?php

namespace App\Http\Controllers;

use App\Models\ParkingSlot;
use App\Models\AdminLog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ParkingSlotController extends Controller
{
    /**
     * Get all parking slots
     */
    public function index(): JsonResponse
    {
        $slots = ParkingSlot::orderBy('slot_number')->get();

        return response()->json([
            'success' => true,
            'data' => $slots,
        ]);
    }

    /**
     * Update parking slot status
     */
    public function update(Request $request, $slotNumber): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:available,occupied',
        ]);

        $slot = ParkingSlot::where('slot_number', $slotNumber)->firstOrFail();
        $oldStatus = $slot->status;
        $slot->update(['status' => $validated['status']]);

        // Log the action
        AdminLog::create([
            'admin_id' => auth()->id(),
            'action' => 'Parking Slot Status Updated',
            'details' => json_encode([
                'slot_number' => $slotNumber,
                'old_status' => $oldStatus,
                'new_status' => $validated['status'],
            ]),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Slot status updated',
            'data' => $slot,
        ]);
    }

    /**
     * Reset all parking slots to available
     */
    public function resetAll(): JsonResponse
    {
        ParkingSlot::query()->update(['status' => 'available']);

        // Log the action
        AdminLog::create([
            'admin_id' => auth()->id(),
            'action' => 'All Parking Slots Reset',
            'details' => 'All slots reset to available status',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'All slots reset to available',
            'data' => ParkingSlot::orderBy('slot_number')->get(),
        ]);
    }

    /**
     * Reset single parking slot
     */
    public function reset($slotNumber): JsonResponse
    {
        $slot = ParkingSlot::where('slot_number', $slotNumber)->firstOrFail();
        $slot->update(['status' => 'available']);

        // Log the action
        AdminLog::create([
            'admin_id' => auth()->id(),
            'action' => 'Parking Slot Reset',
            'details' => json_encode([
                'slot_number' => $slotNumber,
            ]),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Slot reset to available',
            'data' => $slot,
        ]);
    }
}
