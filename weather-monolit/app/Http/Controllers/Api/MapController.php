<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Weather\RadarMapService;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function __construct(private RadarMapService $radar)
    {
    }

    public function baseMapTile(int $z, int $x, int $y)
    {
        $response = $this->radar->baseTile($z, $x, $y);

        if ($response === null) {
            return response('', 404);
        }

        return response($response->body(), 200)
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    public function radarFrames()
    {
        $frames = $this->radar->radarFrames();

        if ($frames === null) {
            return response()->json([
                'error' => 'Не удалось получить список радарных кадров',
            ], 500);
        }

        return response()->json([
            'frames' => $frames,
        ]);
    }

    public function radarTile(Request $request, int $z, int $x, int $y)
    {
        $path = $request->query('path');

        if (!$path) {
            return response('', 404);
        }

        $response = $this->radar->radarTile($path, $z, $x, $y);

        if ($response === null) {
            return response('', 404);
        }

        return response($response->body(), 200)
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'public, max-age=600');
    }
}
