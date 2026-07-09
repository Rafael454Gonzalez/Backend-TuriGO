<?php

/**
 * ===========================================================
 * Archivo: ClimaService.php
 * ===========================================================
 *
 * Descripción:
 * Servicio para la obtención de datos climáticos en tiempo real
 * utilizando la API pública de Open-Meteo. Proporciona información
 * de temperatura, humedad, velocidad del viento y condiciones
 * meteorológicas para una ubicación geográfica dada.
 *
 * Responsabilidad:
 * Consultar la API externa de Open-Meteo, procesar la respuesta,
 * traducir los códigos climáticos a descripciones legibles e
 * iconos, y manejar errores de conexión degradando gracefulmente.
 *
 * Relación con otros archivos:
 * - Modelos: No utiliza modelos propios
 * - Controladores: Turismo\LugarController
 * - Otros: Illuminate\Support\Facades\Http
 *
 * Visible para el usuario:
 * No directamente, pero la información climática es expuesta al
 * usuario final a través del endpoint de detalle de lugar.
 */

namespace App\Services\Turismo;

use Illuminate\Support\Facades\Http;

class ClimaService
{
    private const BASE_URL = 'https://api.open-meteo.com/v1/forecast';

    private const WEATHER_CODES = [
        0 => ['descripcion' => 'Despejado', 'icono' => '☀️'],
        1 => ['descripcion' => 'Parcialmente nublado', 'icono' => '🌤️'],
        2 => ['descripcion' => 'Parcialmente nublado', 'icono' => '🌤️'],
        3 => ['descripcion' => 'Nublado', 'icono' => '☁️'],
        45 => ['descripcion' => 'Neblina', 'icono' => '🌫️'],
        48 => ['descripcion' => 'Neblina', 'icono' => '🌫️'],
        51 => ['descripcion' => 'Llovizna', 'icono' => '🌧️'],
        53 => ['descripcion' => 'Llovizna', 'icono' => '🌧️'],
        55 => ['descripcion' => 'Llovizna fuerte', 'icono' => '🌧️'],
        61 => ['descripcion' => 'Lluvia', 'icono' => '🌧️'],
        63 => ['descripcion' => 'Lluvia moderada', 'icono' => '🌧️'],
        65 => ['descripcion' => 'Lluvia fuerte', 'icono' => '🌧️'],
        80 => ['descripcion' => 'Lluvia ligera', 'icono' => '🌦️'],
        81 => ['descripcion' => 'Lluvia moderada', 'icono' => '🌦️'],
        82 => ['descripcion' => 'Lluvia violenta', 'icono' => '🌧️'],
        95 => ['descripcion' => 'Tormenta', 'icono' => '⛈️'],
        96 => ['descripcion' => 'Tormenta con granizo', 'icono' => '⛈️'],
        99 => ['descripcion' => 'Tormenta con granizo fuerte', 'icono' => '⛈️'],
    ];

    public function obtenerClima(float $latitud, float $longitud): array
    {
        try {
            $response = Http::get(self::BASE_URL, [
                'latitude' => $latitud,
                'longitude' => $longitud,
                'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m',
                'timezone' => 'auto',
            ]);

            if ($response->failed()) {
                throw new \Exception('Error al obtener datos climáticos');
            }

            $data = $response->json();
            $current = $data['current'] ?? [];
            $weatherCode = $current['weather_code'] ?? 0;
            $weatherInfo = self::WEATHER_CODES[$weatherCode] ?? self::WEATHER_CODES[0];

            return [
                'temperatura' => $current['temperature_2m'] ?? 0,
                'descripcion' => $weatherInfo['descripcion'],
                'humedad' => $current['relative_humidity_2m'] ?? 0,
                'viento' => $current['wind_speed_10m'] ?? 0,
                'icono' => $weatherInfo['icono'],
                'unidad_temperatura' => $data['current_units']['temperature_2m'] ?? '°C',
                'unidad_humedad' => $data['current_units']['relative_humidity_2m'] ?? '%',
                'unidad_viento' => $data['current_units']['wind_speed_10m'] ?? 'km/h',
            ];
        } catch (\Exception $e) {
            return [
                'temperatura' => 0,
                'descripcion' => 'No disponible',
                'humedad' => 0,
                'viento' => 0,
                'icono' => '❓',
                'error' => $e->getMessage(),
            ];
        }
    }
}
