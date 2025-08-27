@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 gap-6">
    <!-- Hero Section -->
    <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Geographic Distance Calculator</h1>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Calculate great-circle distances between world capitals using the Haversine formula. 
            Select multiple countries and get real-time distance calculations with live progress updates.
        </p>
    </div>

    <!-- Country Selector Card -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">📍 Select Countries</div>
            <div class="card-subtitle">Choose 2 or more countries to calculate distances between their capitals</div>
        </div>
        <div class="card-body">
            <livewire:country-selector />
        </div>
    </div>

    <!-- Distances Table Card -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">📊 Distance Results</div>
            <div class="card-subtitle">Real-time calculation progress and results</div>
        </div>
        <div class="card-body">
            <livewire:distances-table />
        </div>
    </div>

    <!-- Features Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
        <div class="card">
            <div class="card-body text-center">
                <div class="text-3xl mb-3">🌐</div>
                <h3 class="font-semibold mb-2">Global Coverage</h3>
                <p class="text-sm text-gray-600">Access to world capitals with precise coordinates</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body text-center">
                <div class="text-3xl mb-3">⚡</div>
                <h3 class="font-semibold mb-2">Real-time Updates</h3>
                <p class="text-sm text-gray-600">Live progress tracking with Server-Sent Events</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body text-center">
                <div class="text-3xl mb-3">📥</div>
                <h3 class="font-semibold mb-2">Export Results</h3>
                <p class="text-sm text-gray-600">Download results as CSV for further analysis</p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('livewire:init', () => {
    Livewire.on('distances-calculated', (data) => {
        // Update the distances table component
        Livewire.find('distances-table').set('pairs', data.pairs);
    });
    
    Livewire.on('calculation-error', (message) => {
        alert('Error: ' + message);
    });
});
</script>
@endsection


