<?php

namespace App\Services\Weather;

class WeatherForecastService
{
    public function __construct(private OpenMeteoService $openMeteo)
    {
    }

    public function byCityName(string $city): ?array
    {
        $geoData = $this->openMeteo->searchLocationsByName($city, 1);

        if (empty($geoData['results'][0])) {
            return null;
        }

        $place = $geoData['results'][0];

        return $this->buildResponseFromPlace($place);
    }

    public function byCoordinates(float $latitude, float $longitude): ?array
    {
        $place = $this->openMeteo->reverseGeocode($latitude, $longitude);

        return $this->buildResponse($latitude, $longitude, $place);
    }

    public function suggestions(string $query, int $count = 6): array
    {
        $geoData = $this->openMeteo->searchLocationsByName($query, $count);

        return $geoData['results'] ?? [];
    }

    private function buildResponseFromPlace(array $place): ?array
    {
        $latitude = (float) ($place['latitude'] ?? 0);
        $longitude = (float) ($place['longitude'] ?? 0);

        return $this->buildResponse($latitude, $longitude, $place);
    }

    private function buildResponse(float $latitude, float $longitude, ?array $place = null): ?array
    {
        $weather = $this->openMeteo->forecast($latitude, $longitude);

        if ($weather === null) {
            return null;
        }

        return [
            'city' => [
                'name' => $place['name'] ?? 'Текущее местоположение',
                'country' => $place['country'] ?? null,
                'admin1' => $place['admin1'] ?? null,
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
            'weather' => $weather,
        ];
    }
}
