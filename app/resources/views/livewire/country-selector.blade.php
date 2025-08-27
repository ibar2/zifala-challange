<div>
    <div class="form-group">
        <label class="form-label" for="country-select">Select Countries (Minimum 2)</label>
        <select id="country-select" multiple wire:model="selected" class="form-select" size="8" @if($isLoading) disabled @endif wire:loading.attr="disabled" wire:target="submit">
            @forelse($all as $country)
                <option value="{{ $country['iso2'] }}">
                    {{ $country['iso2'] }} - {{ $country['name'] }} - {{ $country['capital'] }}
                </option>
            @empty
                <option disabled>No countries available</option>
            @endforelse
        </select>
        <div class="mt-2 text-sm text-gray-600">
            Hold Ctrl (or Cmd on Mac) to select multiple countries
        </div>
    </div>

    <div class="flex items-center gap-4">
        <button id="calculate-btn" type="button" 
                wire:click="submit" 
                class="btn btn-primary"
                data-action="calculate"
                @if($isLoading) disabled @endif
                wire:loading.attr="disabled" wire:target="submit" aria-busy="{{ $isLoading ? 'true' : 'false' }}">
            <span wire:loading.remove wire:target="submit">🚀 Calculate Distances</span>
            <span wire:loading wire:target="submit" class="flex items-center gap-2">
                <div class="loading-spinner"></div>
                Calculating...
            </span>
        </button>
        
        @if(count($selected) > 0)
            <div class="text-sm text-gray-600">
                <span class="font-medium">{{ count($selected) }}</span> countries selected
            </div>
        @endif
    </div>

    @if($isLoading)
        <div class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded-md">
            <div class="flex items-center gap-2 text-blue-800">
                <div class="loading-spinner"></div>
                <span class="text-sm">Calculating distances...</span>
            </div>
        </div>
    @endif

    @if(count($selected) < 2 && count($selected) > 0)
        <div class="mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded-md">
            <div class="flex items-center gap-2 text-yellow-800">
                <span>⚠️</span>
                <span class="text-sm">Please select at least 2 countries to calculate distances</span>
            </div>
        </div>
    @endif

    @if(count($selected) === 0)
        <div class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded-md">
            <div class="flex items-center gap-2 text-blue-800">
                <span>ℹ️</span>
                <span class="text-sm">Select countries from the list above to get started</span>
            </div>
        </div>
    @endif
</div>


