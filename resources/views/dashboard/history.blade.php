@extends('layouts.app')

@section('title', 'Parking History - Smart Parking System')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div>
        <h1 class="text-4xl font-bold text-gray-900">Parking History</h1>
        <p class="text-gray-600 mt-2">Complete log of all entry and exit events</p>
    </div>

    <!-- Events Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-900">Parking Events Log</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Slot</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Event Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Timestamp</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Sensor Value</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($events as $event)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-semibold text-sm">
                                {{ $event->slot_number }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center space-x-2 px-3 py-1 rounded-full text-sm font-medium {{ $event->event_type === 'entry' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                <i class="fas {{ $event->event_type === 'entry' ? 'fa-arrow-right' : 'fa-arrow-left' }}"></i>
                                <span>{{ ucfirst($event->event_type) }}</span>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $event->timestamp->format('Y-m-d H:i:s') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $event->sensor_value ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                Logged
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center space-y-2">
                                <i class="fas fa-inbox text-4xl text-gray-300"></i>
                                <p>No parking events recorded yet</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($events->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
            <div class="text-sm text-gray-600">
                Showing <span class="font-semibold">{{ $events->firstItem() }}</span> to <span class="font-semibold">{{ $events->lastItem() }}</span> of <span class="font-semibold">{{ $events->total() }}</span> events
            </div>
            <div class="flex space-x-2">
                @if($events->onFirstPage())
                    <button class="px-3 py-2 bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">Previous</button>
                @else
                    <a href="{{ $events->previousPageUrl() }}" class="px-3 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">Previous</a>
                @endif

                @if($events->hasMorePages())
                    <a href="{{ $events->nextPageUrl() }}" class="px-3 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">Next</a>
                @else
                    <button class="px-3 py-2 bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">Next</button>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
