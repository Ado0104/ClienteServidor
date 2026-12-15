<?php

/**
 * Utilidades del Servidor para la arquitectura Cliente-Servidor MVC.
 *
 * Centraliza sanitización de salidas, detección de modo parcial (para nodo cliente
 * desacoplado) y redirecciones seguras.
 */

class AppHelper
{
    /**
     * Escapa texto para prevenir XSS en vistas HTML.
     *
     * @param mixed $value Valor a escapar
     * @return string Cadena segura para HTML
     */
    public static function escape($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Indica si la petición proviene de un nodo cliente desacoplado (fragmento HTML).
     *
     * @return bool
     */
    public static function isPartialRequest(): bool
    {
        $partialParam = $_GET['partial'] ?? $_POST['partial'] ?? null;
        if ($partialParam === '1') {
            return true;
        }
        $header = $_SERVER['HTTP_X_CLIENT_NODE'] ?? '';
        return $header === '1';
    }

    /**
     * Construye una URL relativa para acciones MVC, preservando modo parcial si aplica.
     *
     * @param string $controller Nombre del controlador
     * @param string $action     Nombre de la acción
     * @param array  $params     Parámetros adicionales
     * @return string
     */
    public static function routeUrl(string $controller, string $action, array $params = []): string
    {
        $query = array_merge([
            'controller' => $controller,
            'action' => $action,
        ], $params);

        if (self::isPartialRequest() && !isset($query['partial'])) {
            $query['partial'] = '1';
        }

        return '/index.php?' . http_build_query($query);
    }

    /**
     * Redirige al cliente tras una operación POST/GET preservando el modo parcial.
     *
     * @param string $controller Nombre del controlador
     * @param string $action     Nombre de la acción
     * @param array  $params     Parámetros adicionales
     * @return void
     */
    public static function redirect(string $controller, string $action, array $params = []): void
    {
        header('Location: ' . self::routeUrl($controller, $action, $params));
        exit;
    }

    /**
     * Envía encabezados CORS seguros para comunicación Cliente (Nodo 1) -> Servidor (Nodo 2).
     *
     * @return void
     */
    public static function sendCorsHeaders(): void
    {
        $allowedOrigin = getenv('ALLOWED_CLIENT_ORIGIN');
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';

        $privateIpPattern = '#^https?://(localhost|127\.0\.0\.\d+|192\.168\.\d+\.\d+|'
            . '10\.\d+\.\d+\.\d+|172\.\d+\.\d+\.\d+)(:\d+)?$#';

        if ($allowedOrigin !== false && $allowedOrigin !== '') {
            header('Access-Control-Allow-Origin: ' . $allowedOrigin);
        } elseif ($origin !== '' && preg_match($privateIpPattern, $origin) === 1) {
            header('Access-Control-Allow-Origin: ' . $origin);
            header('Vary: Origin');
        }

        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, X-Client-Node');
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }
}
