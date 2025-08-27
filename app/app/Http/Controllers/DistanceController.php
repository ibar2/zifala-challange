<?php

namespace App\Http\Controllers;

use App\Helpers\Geo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DistanceController extends Controller
{
    protected function loadData(): array
    {
        $path = storage_path('data/capitals.json');
        if (!is_file($path)) {
            return [];
        }
        $json = file_get_contents($path);
        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }

    public function compute(Request $req): JsonResponse
    {
        $validated = $req->validate([
            'countries' => ['required', 'array', 'min:2'],
            'countries.*' => ['string', 'min:2', 'max:3'],
        ]);

        $countries = array_map(static function ($c) {
            return strtoupper((string) $c);
        }, $validated['countries']);

        $capitals = $this->loadData();
        $unknown = array_values(array_diff(array_unique($countries), array_keys($capitals)));
        if (!empty($unknown)) {
            return response()->json(['error' => 'Unknown country codes: ' . implode(', ', $unknown)], 422);
        }

        $pairs = [];
        $n = count($countries);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $a = $countries[$i];
                $b = $countries[$j];
                $aData = $capitals[$a];
                $bData = $capitals[$b];
                $km = Geo::haversineKm((float) $aData['lat'], (float) $aData['lon'], (float) $bData['lat'], (float) $bData['lon']);
                $pairs[] = ['a' => $a, 'b' => $b, 'km' => $km];
            }
        }

        usort($pairs, static function ($x, $y) {
            if ($x['km'] === $y['km']) {
                return 0;
            }
            return ($x['km'] < $y['km']) ? 1 * -1 : 1;
        });

        return response()->json([
            'pairs' => $pairs,
            'count' => count($pairs),
            'unit' => 'km',
        ]);
    }

    public function downloadCsv(Request $req): BinaryFileResponse
    {
        $validated = $req->validate([
            'pairs' => ['required', 'array', 'min:1'],
            'pairs.*.a' => ['required', 'string', 'min:2', 'max:3'],
            'pairs.*.b' => ['required', 'string', 'min:2', 'max:3'],
            'pairs.*.km' => ['required'],
        ]);

        $pairs = array_map(static function ($row) {
            return [
                'a' => strtoupper((string) $row['a']),
                'b' => strtoupper((string) $row['b']),
                'km' => (string) $row['km'],
            ];
        }, $validated['pairs']);

        $timestamp = date('Ymd_His');
        $path = storage_path('app/pairs_' . $timestamp . '.csv');

        $fh = fopen($path, 'w');
        fputcsv($fh, ['a', 'b', 'km']);
        foreach ($pairs as $row) {
            fputcsv($fh, [$row['a'], $row['b'], $row['km']]);
        }
        fclose($fh);

        return response()->download($path)->deleteFileAfterSend(true);
    }
}


