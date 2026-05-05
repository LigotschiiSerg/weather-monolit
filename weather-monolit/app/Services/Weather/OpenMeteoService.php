<?php

namespace App\Services\Weather;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class OpenMeteoService
{
    public function searchLocationsByName(string $name, int $count = 1): array
    {
        $response = Http::withoutVerifying()
            ->timeout(15)
            ->get('https://geocoding-api.open-meteo.com/v1/search', [
                'name' => $name,
                'count' => $count,
                'language' => 'ru',
                'format' => 'json',
            ]);

        if (!$response->successful()) {
            return [];
        }

        return $response->json() ?? [];
    }

    public function reverseGeocode(float $latitude, float $longitude): array
    {
        $response = Http::withoutVerifying()
            ->timeout(15)
            ->get('https://geocoding-api.open-meteo.com/v1/reverse', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'language' => 'ru',
                'format' => 'json',
            ]);

        if ($response->successful()) {
            $data = $response->json() ?? [];

            if (!empty($data['results'][0])) {
                return $this->normalizePlace($data['results'][0], $latitude, $longitude);
            }
        }

        return $this->reverseGeocodeWithNominatim($latitude, $longitude);
    }

    public function forecast(float $latitude, float $longitude): ?array
    {
        $response = Http::withoutVerifying()
            ->timeout(20)
            ->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'current' => 'temperature_2m,apparent_temperature,relative_humidity_2m,surface_pressure,visibility,wind_speed_10m,weather_code,is_day',
                'hourly' => 'temperature_2m,apparent_temperature,relative_humidity_2m,surface_pressure,visibility,wind_speed_10m,weather_code,is_day',
                'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max,sunrise,sunset',
                'timezone' => 'auto',
                'forecast_days' => 14,
                'forecast_hours' => 336,
            ]);

        if (!$response->successful()) {
            return null;
        }

        return $response->json();
    }

    public function normalizePlace(array $place, float $latitude, float $longitude): array
    {
        $name = $place['name']
            ?? $place['city']
            ?? $place['town']
            ?? $place['village']
            ?? $place['admin2']
            ?? $place['admin1']
            ?? 'Текущее местоположение';

        return [
            'name' => $name,
            'country' => $place['country'] ?? null,
            'admin1' => $place['admin1'] ?? null,
            'latitude' => $place['latitude'] ?? $latitude,
            'longitude' => $place['longitude'] ?? $longitude,
        ];
    }

    private function reverseGeocodeWithNominatim(float $latitude, float $longitude): array
    {
        $fallback = Http::withoutVerifying()
            ->timeout(15)
            ->withHeaders([
                'User-Agent' => 'Weatherly Laravel App',
                'Accept-Language' => 'ru',
            ])
            ->get('https://nominatim.openstreetmap.org/reverse', [
                'lat' => $latitude,
                'lon' => $longitude,
                'format' => 'jsonv2',
                'zoom' => 10,
                'addressdetails' => 1,
            ]);

        if ($fallback->successful()) {
            $data = $fallback->json() ?? [];
            $address = $data['address'] ?? [];

            $name = $address['city']
                ?? $address['town']
                ?? $address['village']
                ?? $address['municipality']
                ?? $address['county']
                ?? $address['state_district']
                ?? $data['name']
                ?? null;

            return [
                'name' => $name ?: 'Текущее местоположение',
                'country' => $address['country'] ?? null,
                'admin1' => $address['state'] ?? $address['region'] ?? null,
                'latitude' => $latitude,
                'longitude' => $longitude,
            ];
        }

        return [
            'name' => 'Текущее местоположение',
            'country' => null,
            'admin1' => null,
            'latitude' => $latitude,
            'longitude' => $longitude,
        ];
    }
}
