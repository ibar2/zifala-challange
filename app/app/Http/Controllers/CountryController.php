<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class CountryController extends Controller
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

    public function index(): JsonResponse
    {
        return response()->json(array_values($this->loadData()));
    }
}


