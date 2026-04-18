<?php

namespace App\Http\Controllers;

use App\Models\ParkingEvent;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ParkingEventController extends Controller
{
    /**
     * Get all parking events with pagination
     */
    public function index(Request $request): JsonResponse
    {
        $query = ParkingEvent::orderBy('timestamp', 'desc');

        // Filter by slot number if provided
        if ($request->has('slot_number')) {
            $query->where('slot_number', $request->input('slot_number'));
        }

        // Filter by event type if provided
        if ($request->has('event_type')) {
            $query->where('event_type', $request->input('event_type'));
        }

        $events = $query->paginate($request->input('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $events,
        ]);
    }

    /**
     * Get events for a specific slot
     */
    public function slotHistory($slotNumber): JsonResponse
    {
        $events = ParkingEvent::where('slot_number', $slotNumber)
            ->orderBy('timestamp', 'desc')
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'slot_number' => $slotNumber,
            'data' => $events,
        ]);
    }

    /**
     * Get statistics for a specific slot
     */
    public function slotStatistics($slotNumber): JsonResponse
    {
        $entries = ParkingEvent::where('slot_number', $slotNumber)
            ->where('event_type', 'entry')
            ->count();

        $exits = ParkingEvent::where('slot_number', $slotNumber)
            ->where('event_type', 'exit')
            ->count();

        return response()->json([
            'success' => true,
            'slot_number' => $slotNumber,
            'total_entries' => $entries,
            'total_exits' => $exits,
            'current_occupancy' => $entries - $exits > 0 ? 'occupied' : 'available',
        ]);
    }
}
