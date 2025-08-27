<?php

namespace App\Http\Controllers;

use App\Helpers\Geo;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SSEController extends Controller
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

    public function stream(Request $req)
    {
        $countriesParam = $req->query('countries');
        if ($countriesParam === null) {
            return response()->json(['error' => 'countries is required'], 422);
        }
        $decoded = json_decode($countriesParam, true);
        if (!is_array($decoded) || count($decoded) < 2) {
            return response()->json(['error' => 'countries must be a JSON array with at least 2 items'], 422);
        }
        $countries = array_map(static function ($c) {
            return strtoupper((string) $c);
        }, $decoded);
        foreach ($countries as $c) {
            if (!is_string($c) || strlen($c) < 2 || strlen($c) > 3) {
                return response()->json(['error' => 'country codes must be strings of length 2-3'], 422);
            }
        }

        $capitals = $this->loadData();
        $unknown = array_values(array_diff(array_unique($countries), array_keys($capitals)));
        if (!empty($unknown)) {
            return response()->json(['error' => 'Unknown country codes: ' . implode(', ', $unknown)], 422);
        }

        $response = new StreamedResponse(function () use ($countries, $capitals) {
            $pairs = [];
            $n = count($countries);
            for ($i = 0; $i < $n - 1; $i++) {
                for ($j = $i + 1; $j < $n; $j++) {
                    $pairs[] = [$countries[$i], $countries[$j]];
                }
            }
            $total = count($pairs);
            $done = 0;
            foreach ($pairs as [$a, $b]) {
                $aData = $capitals[$a];
                $bData = $capitals[$b];
                $km = Geo::haversineKm((float) $aData['lat'], (float) $aData['lon'], (float) $bData['lat'], (float) $bData['lon']);
                $done++;
                $payload = [
                    'done' => $done,
                    'total' => $total,
                    'latest' => ['a' => $a, 'b' => $b, 'km' => $km],
                ];
                echo 'data: ' . json_encode($payload) . "\n\n";
                if (function_exists('ob_flush')) { @ob_flush(); }
                flush();
            }
            echo 'event: done' . "\n";
            echo 'data: ' . json_encode(['status' => 'finished']) . "\n\n";
            if (function_exists('ob_flush')) { @ob_flush(); }
            flush();
        });

        $response->headers->set('Content-Type', 'text/event-stream');
        $response->headers->set('Cache-Control', 'no-cache');
        $response->headers->set('Connection', 'keep-alive');

        return $response;
    }
}


