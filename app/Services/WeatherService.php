<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class WeatherService
{
    public function getCurrentWeather(float $lat, float $lon): array
    {
        return Cache::remember(
            "weather_{$lat}_{$lon}",
            now()->addMinutes(10),
            function () use ($lat, $lon) {

                $response = Http::get(
                    'https://api.openweathermap.org/data/2.5/weather',
                    [
                        'lat'   => $lat,
                        'lon'   => $lon,
                        'appid'=> config('services.openweather.key'),
                        'units'=> 'metric',
                        'lang' => 'fr',
                    ]
                );

                if ($response->failed()) {
                    return [];
                }

                $data = $response->json();

                return [
                    'temperature' => $data['main']['temp'] ?? null,
                    'humidity'    => $data['main']['humidity'] ?? null,
                    'rain'        => $data['rain']['1h'] ?? 0,
                    'description' => $data['weather'][0]['description'] ?? '',
                    'icon'        => $data['weather'][0]['icon'] ?? '',
                ];
            }
        );
    }
    
}
