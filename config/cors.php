<?php
/**
 * Configuración CORS — Cross-Origin Resource Sharing
 *
 * Descripción:
 * Define las políticas de intercambio de recursos entre orígenes cruzados
 * para la API de TuriGo. Permite que el frontend (Vite + React) se comunique
 * con el backend desde un dominio/puerto diferente.
 *
 * Responsabilidad:
 * - Especificar qué orígenes, métodos y cabeceras están permitidos.
 * - Habilitar el envío de cookies/credenciales (necesario para Sanctum).
 *
 * Configuración destacada:
 * - paths: ['api/*', 'sanctum/csrf-cookie'] → Aplica CORS a rutas API y CSRF.
 * - allowed_methods: ['*'] → Todos los métodos HTTP permitidos.
 * - allowed_origins: ['*'] → Cualquier origen permitido (ajustar en producción).
 * - supports_credentials: true → Permite envío de cookies de sesión.
 */

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['*'],
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => true,
];
