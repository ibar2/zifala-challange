<?php

namespace App\Livewire;

use Livewire\Component;

class DistancesTable extends Component
{
    public array $pairs = [];
    public array $all = [];

    protected $listeners = [
        'distances-calculated' => 'onCalculated',
    ];

    public function mount(): void
    {
        $path = storage_path('data/capitals.json');
        if (is_file($path)) {
            $json = file_get_contents($path);
            $data = json_decode($json, true);
            $this->all = is_array($data) ? array_values($data) : [];
        }
    }

    public function onCalculated($payload): void
    {
        if (is_array($payload) && isset($payload['pairs']) && is_array($payload['pairs'])) {
            $this->pairs = $payload['pairs'];
        }
    }

    public function download(): void
    {
        if (empty($this->pairs)) {
            return;
        }
        $this->dispatch('download-csv', ['pairs' => $this->pairs]);
    }

    public function render()
    {
        return view('livewire.distances-table');
    }
}


