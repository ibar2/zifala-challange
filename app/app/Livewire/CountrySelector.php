<?php

namespace App\Livewire;

use Livewire\Component;
use App\Helpers\Geo;

class CountrySelector extends Component
{
    public array $all = [];
    public array $selected = [];
    public bool $isLoading = false;

    public function mount(): void
    {
        $path = storage_path('data/capitals.json');
        if (is_file($path)) {
            $json = file_get_contents($path);
            $data = json_decode($json, true);
            $this->all = is_array($data) ? array_values($data) : [];
        }
    }

    protected function loadMap(): array
    {
        $path = storage_path('data/capitals.json');
        if (!is_file($path)) {
            return [];
        }
        $json = file_get_contents($path);
        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }

    public function submit(): void
    {
        if (count($this->selected) < 2 || $this->isLoading) {
            return;
        }

        $this->isLoading = true;

        try {
            $codes = array_values(array_map('strtoupper', $this->selected));
            $capitals = $this->loadMap();

            $unknown = array_values(array_diff(array_unique($codes), array_keys($capitals)));
            if (!empty($unknown)) {
                $this->dispatch('calculation-error', 'Unknown country codes: '.implode(', ', $unknown));
                return;
            }

            $pairs = [];
            $n = count($codes);
            for ($i = 0; $i < $n - 1; $i++) {
                for ($j = $i + 1; $j < $n; $j++) {
                    $a = $codes[$i];
                    $b = $codes[$j];
                    $aData = $capitals[$a];
                    $bData = $capitals[$b];
                    $km = Geo::haversineKm((float) $aData['lat'], (float) $aData['lon'], (float) $bData['lat'], (float) $bData['lon']);
                    $pairs[] = ['a' => $a, 'b' => $b, 'km' => $km];
                }
            }

            usort($pairs, static function ($x, $y) {
                if ($x['km'] === $y['km']) { return 0; }
                return $x['km'] <=> $y['km'];
            });

            $payload = [
                'pairs' => $pairs,
                'count' => count($pairs),
                'unit' => 'km',
            ];

            $this->dispatch('distances-calculated', $payload);
            $this->dispatch('distances-calculated', $payload)->to(\App\Livewire\DistancesTable::class);
        } catch (\Throwable $e) {
            $this->dispatch('calculation-error', 'Failed: '.$e->getMessage());
        } finally {
            $this->isLoading = false;
        }
    }

    public function render()
    {
        return view('livewire.country-selector');
    }
}


