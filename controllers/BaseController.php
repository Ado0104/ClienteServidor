<?php

/**
 * Controlador Base
 *
 * Proporciona utilidades comunes de validación, renderizado y redirección
 * para todos los controladores de expansión sin duplicar lógica.
 */

require_once __DIR__ . '/../config/AppHelper.php';

abstract class BaseController
{
    /**
     * Valida y obtiene un ID entero positivo desde parámetros GET o POST.
     *
     * @param array  $source Origen de datos ($_GET o $_POST)
     * @param string $key    Clave del identificador
     * @return int|null
     */
    protected function extractPositiveId(array $source, string $key = 'id'): ?int
    {
        if (!isset($source[$key]) || !is_numeric($source[$key])) {
            return null;
        }
        $id = (int) $source[$key];
        return $id > 0 ? $id : null;
    }

    /**
     * Valida que un campo de texto no esté vacío y no exceda la longitud máxima.
     *
     * @param array  $data      Datos recibidos del cliente
     * @param string $field     Nombre del campo
     * @param string $label     Etiqueta legible para el mensaje de error
     * @param int    $maxLength Longitud máxima permitida
     * @param array  $errors    Arreglo de errores acumulado (por referencia)
     * @return void
     */
    protected function requireText(
        array $data,
        string $field,
        string $label,
        int $maxLength,
        array &$errors
    ): void {
        $value = trim((string) ($data[$field] ?? ''));
        if ($value === '') {
            $errors[$field] = $label . ' es requerido';
            return;
        }
        if (mb_strlen($value) > $maxLength) {
            $errors[$field] = $label . ' no puede exceder ' . $maxLength . ' caracteres';
        }
    }

    /**
     * Valida un entero dentro de un rango permitido.
     *
     * @param array  $data   Datos recibidos del cliente
     * @param string $field  Nombre del campo
     * @param string $label  Etiqueta legible
     * @param int    $min    Valor mínimo
     * @param int    $max    Valor máximo
     * @param array  $errors Arreglo de errores acumulado (por referencia)
     * @return void
     */
    protected function requireIntRange(
        array $data,
        string $field,
        string $label,
        int $min,
        int $max,
        array &$errors
    ): void {
        if (!isset($data[$field]) || $data[$field] === '' || filter_var($data[$field], FILTER_VALIDATE_INT) === false) {
            $errors[$field] = $label . ' debe ser un número entero válido';
            return;
        }
        $val = (int) $data[$field];
        if ($val < $min || $val > $max) {
            $errors[$field] = $label . ' debe estar entre ' . $min . ' y ' . $max;
        }
    }

    /**
     * Valida un número decimal no negativo.
     *
     * @param array  $data   Datos recibidos del cliente
     * @param string $field  Nombre del campo
     * @param string $label  Etiqueta legible
     * @param array  $errors Arreglo de errores acumulado (por referencia)
     * @return void
     */
    protected function requireNonNegativeDecimal(array $data, string $field, string $label, array &$errors): void
    {
        if (!isset($data[$field]) || $data[$field] === '' || !is_numeric($data[$field])) {
            $errors[$field] = $label . ' debe ser un valor numérico válido';
            return;
        }
        if ((float) $data[$field] < 0) {
            $errors[$field] = $label . ' no puede ser negativo';
        }
    }

    /**
     * Valida que un valor pertenezca a una lista permitida.
     *
     * @param array  $data    Datos recibidos del cliente
     * @param string $field   Nombre del campo
     * @param string $label   Etiqueta legible
     * @param array  $allowed Valores permitidos
     * @param array  $errors  Arreglo de errores acumulado (por referencia)
     * @return void
     */
    protected function requireInList(
        array $data,
        string $field,
        string $label,
        array $allowed,
        array &$errors
    ): void {
        $value = (string) ($data[$field] ?? '');
        if (!in_array($value, $allowed, true)) {
            $errors[$field] = $label . ' seleccionado no es válido';
        }
    }

    /**
     * Renderiza una vista pasando variables al ámbito local de la plantilla.
     *
     * @param string $relativeView Ruta relativa dentro de views/
     * @param array  $data         Variables para la vista
     * @return void
     */
    protected function render(string $relativeView, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../views/' . $relativeView;
    }

    /**
     * Redirige a una ruta MVC preservando el modo parcial cuando aplica.
     *
     * @param string $controller Controlador destino
     * @param string $action     Acción destino
     * @param array  $params     Parámetros extra
     * @return void
     */
    protected function redirect(string $controller, string $action, array $params = []): void
    {
        AppHelper::redirect($controller, $action, $params);
    }
}
