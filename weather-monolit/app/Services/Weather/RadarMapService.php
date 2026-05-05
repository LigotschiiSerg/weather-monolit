<?php

namespace App\Services\Weather;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class RadarMapService
{
    public function baseTile(int $z, int $x, int $y): ?Response
    {
        $response = Http::withoutVerifying()
            ->timeout(20)
            ->withHeaders([
                'User-Agent' => 'Weatherly Laravel App',
            ])
            ->get("https://tile.openstreetmap.org/{$z}/{$x}/{$y}.png");

        return $response->successful() ? $response : null;
    }

    public function radarFrames(): ?array
    {
        $response = Http::withoutVerifying()
            ->timeout(20)
            ->withHeaders([
                'User-Agent' => 'Weatherly Laravel App',
            ])
            ->get('https://api.rainviewer.com/public/weather-maps.json');

        if (!$response->successful()) {
            return null;
        }

        $data = $response->json() ?? [];
        $past = $data['radar']['past'] ?? [];
        $nowcast = $data['radar']['nowcast'] ?? [];
        $frames = array_merge($past, $nowcast);

        return array_map(function ($frame) {
            return [
                'time' => $frame['time'] ?? null,
                'path' => $frame['path'] ?? null,
            ];
        }, $frames);
    }

    public function radarTile(string $path, int $z, int $x, int $y): ?Response
    {
        $url = sprintf('https://tilecache.rainviewer.com%s/256/%d/%d/%d/2/1_1.png', $path, $z, $x, $y);

        $response = Http::withoutVerifying()
            ->timeout(20)
            ->withHeaders([
                'User-Agent' => 'Weatherly Laravel App',
            ])
            ->get($url);

        return $response->successful() ? $response : null;
    }
}
