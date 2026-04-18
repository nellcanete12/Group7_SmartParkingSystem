@extends('layouts.app')

@section('title', 'Dashboard - Smart Parking System')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div>
        <h1 class="text-4xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-600 mt-2">Real-time parking slot management and monitoring</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total Slots</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2" id="total-slots">{{ $totalSlots }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-square text-blue-500 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Occupied</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2" id="occupied-slots">{{ $occupiedSlots }}</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-car text-red-500 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Available</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2" id="available-slots">{{ $availableSlots }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-500 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Occupancy Rate</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2" id="occupancy-rate">{{ $occupancyRate }}%</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-percent text-purple-500 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Parking Slots Grid -->
    <div class="bg-white rounded-lg shadow-md p-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Parking Slots (1-6)</h2>
            <button onclick="resetAllSlots()" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition flex items-center space-x-2">
                <i class="fas fa-redo"></i>
                <span>Reset All</span>
            </button>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($slots as $slot)
            <div class="slot-indicator {{ $slot->status === 'occupied' ? 'slot-occupied' : 'slot-available' }} rounded-lg p-6 text-center text-white cursor-pointer hover:shadow-xl transition" onclick="toggleSlot({{ $slot->slot_number }})">
                <div class="text-4xl font-bold mb-2">{{ $slot->slot_number }}</div>
                <div class="text-sm font-semibold uppercase">{{ $slot->status }}</div>
                <div class="text-xs mt-2 opacity-80">{{ $slot->last_updated->format('H:i') }}</div>
                <button onclick="event.stopPropagation(); resetSlot({{ $slot->slot_number }})" class="mt-3 w-full px-2 py-1 bg-white bg-opacity-20 rounded hover:bg-opacity-30 transition text-xs font-semibold">
                    Reset
                </button>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Recent Events -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Parking Events -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Recent Parking Events</h3>
            <div class="space-y-3 max-h-80 overflow-y-auto">
                @forelse($recentEvents as $event)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $event->event_type === 'entry' ? 'bg-green-100' : 'bg-red-100' }}">
                            <i class="fas {{ $event->event_type === 'entry' ? 'fa-arrow-right text-green-600' : 'fa-arrow-left text-red-600' }}"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Slot {{ $event->slot_number }}</p>
                            <p class="text-xs text-gray-500">{{ ucfirst($event->event_type) }}</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600">{{ $event->timestamp->diffForHumans() }}</p>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">No recent events</p>
                @endforelse
            </div>
        </div>

        <!-- Admin Logs -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Admin Activity Log</h3>
            <div class="space-y-3 max-h-80 overflow-y-auto">
                @forelse($adminLogs as $log)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                            <i class="fas fa-user-shield text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $log->admin->name }}</p>
                            <p class="text-xs text-gray-500">{{ $log->action }}</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600">{{ $log->timestamp->diffForHumans() }}</p>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">No admin activity</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function toggleSlot(slotNumber) {
    const currentStatus = document.querySelector(`[data-slot="${slotNumber}"]`)?.textContent.toLowerCase();
    const newStatus = currentStatus === 'occupied' ? 'available' : 'occupied';
    updateSlotStatus(slotNumber, newStatus);
}

function updateSlotStatus(slotNumber, status) {
    fetch(`/api/parking-slots/${slotNumber}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

function resetSlot(slotNumber) {
    if (confirm(`Reset slot ${slotNumber} to available?`)) {
        fetch(`/api/parking-slots/${slotNumber}/reset`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => console.error('Error:', error));
    }
}

function resetAllSlots() {
    if (confirm('Reset all slots to available? This action cannot be undone.')) {
        fetch('/api/parking-slots/reset-all', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => console.error('Error:', error));
    }
}
</script>
@endsection
