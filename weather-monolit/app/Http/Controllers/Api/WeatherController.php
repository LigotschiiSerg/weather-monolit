<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Weather\CitySuggestionsRequest;
use App\Http\Requests\Weather\CoordinatesWeatherRequest;
use App\Http\Requests\Weather\WeatherSearchRequest;
use App\Services\Weather\WeatherForecastService;

class WeatherController extends Controller
{
    public function __construct(private WeatherForecastService $weather)
    {
    }

    public function search(WeatherSearchRequest $request)
    {
        $result = $this->weather->byCityName(trim($request->query('city')));

        if ($result === null) {
            return response()->json([
                'error' => 'Город не найден или прогноз недоступен',
            ], 404);
        }

        return response()->json($result);
    }

    public function suggestCities(CitySuggestionsRequest $request)
    {
        $query = trim((string) $request->query('query', ''));

        if (mb_strlen($query) < 2) {
            return response()->json([
                'results' => [],
            ]);
        }

        return response()->json([
            'results' => $this->weather->suggestions($query, 6),
        ]);
    }

    public function weatherByCoordinates(CoordinatesWeatherRequest $request)
    {
        $result = $this->weather->byCoordinates(
            (float) $request->validated('latitude'),
            (float) $request->validated('longitude')
        );

        if ($result === null) {
            return response()->json([
                'error' => 'Не удалось получить прогноз погоды',
            ], 500);
        }

        return response()->json($result);
    }
}
