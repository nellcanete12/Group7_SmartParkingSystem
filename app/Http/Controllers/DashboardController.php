<?php

namespace App\Http\Controllers;

use App\Models\ParkingSlot;
use App\Models\ParkingEvent;
use App\Models\AdminLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard
     */
    public function index(): View
    {
        $slots = ParkingSlot::orderBy('slot_number')->get();
        $totalSlots = $slots->count();
        $occupiedSlots = $slots->where('status', 'occupied')->count();
        $availableSlots = $slots->where('status', 'available')->count();
        $occupancyRate = $totalSlots > 0 ? round(($occupiedSlots / $totalSlots) * 100, 2) : 0;

        $recentEvents = ParkingEvent::orderBy('timestamp', 'desc')->limit(10)->get();
        $adminLogs = AdminLog::with('admin')->orderBy('timestamp', 'desc')->limit(5)->get();

        return view('dashboard.index', [
            'slots' => $slots,
            'totalSlots' => $totalSlots,
            'occupiedSlots' => $occupiedSlots,
            'availableSlots' => $availableSlots,
            'occupancyRate' => $occupancyRate,
            'recentEvents' => $recentEvents,
            'adminLogs' => $adminLogs,
        ]);
    }

    /**
     * Show parking history
     */
    public function history(): View
    {
        $events = ParkingEvent::orderBy('timestamp', 'desc')->paginate(20);

        return view('dashboard.history', [
            'events' => $events,
        ]);
    }

    /**
     * Show documentation
     */
    public function documentation(): View
    {
        return view('dashboard.documentation');
    }

    /**
     * Get parking statistics (AJAX)
     */
    public function getStatistics()
    {
        $slots = ParkingSlot::all();
        $occupied = $slots->where('status', 'occupied')->count();
        $available = $slots->where('status', 'available')->count();
        $total = $slots->count();

        return response()->json([
            'total_slots' => $total,
            'occupied_slots' => $occupied,
            'available_slots' => $available,
            'occupancy_rate' => $total > 0 ? round(($occupied / $total) * 100, 2) : 0,
        ]);
    }
}
