<div>
    @if(count($pairs) > 0)
        @php
            $sorted = $pairs;
            usort($sorted, function($a,$b){ return $a['km'] <=> $b['km']; });
            $fastest = $sorted[0];
            $slowest = $sorted[count($sorted)-1];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Shortest Distance</div>
                    <div class="card-subtitle">Closest pair among selected capitals</div>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-sm text-gray-600">Country A</div>
                            <div class="text-2xl font-bold">{{ $fastest['a'] }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-600">Country B</div>
                            <div class="text-2xl font-bold">{{ $fastest['b'] }}</div>
                        </div>
                    </div>
                    <div class="mt-4 text-3xl font-extrabold" style="color:#00a651">{{ number_format($fastest['km'],1) }} km</div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Longest Distance</div>
                    <div class="card-subtitle">Farthest pair among selected capitals</div>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-sm text-gray-600">Country A</div>
                            <div class="text-2xl font-bold">{{ $slowest['a'] }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-600">Country B</div>
                            <div class="text-2xl font-bold">{{ $slowest['b'] }}</div>
                        </div>
                    </div>
                    <div class="mt-4 text-3xl font-extrabold" style="color:#d13212">{{ number_format($slowest['km'],1) }} km</div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">All Pairwise Distances</h3>
            <button type="button" wire:click="download" class="btn btn-success">📥 Download CSV</button>
        </div>

        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Country A</th>
                        <th>Country B</th>
                        <th>Distance (km)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sorted as $pair)
                        <tr>
                            <td>{{ $pair['a'] }}</td>
                            <td>{{ $pair['b'] }}</td>
                            <td class="font-mono font-semibold">{{ number_format($pair['km'], 1) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-center text-sm text-gray-600">Showing {{ count($pairs) }} distance calculations</div>
    @else
        <div class="empty-state">
            <div class="empty-state-icon">🌍</div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No Results Yet</h3>
            <p class="text-gray-600">Select countries above and click "Calculate Distances" to see results here.</p>
        </div>
    @endif
</div>


