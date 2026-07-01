<?php

require_once __DIR__ . '/../models/PerfilLaboral.php';
require_once __DIR__ . '/../services/Sanitizacion.php';
require_once __DIR__ . '/../services/Validacion.php';
require_once __DIR__ . '/../services/FirmaDigital.php';

class PerfilController
{
    /**
     * Guarda un perfil laboral.
     */
    public static function guardar(array $post): array
    {
        // -----------------------------
        // Sanitización
        // -----------------------------
        $datos = [
            'codigo_empleado' => Sanitizacion::entero($post['codigo_empleado'] ?? 0),
            'id_ocupacion'    => Sanitizacion::entero($post['id_ocupacion'] ?? 0),
            'id_tipoempleado' => Sanitizacion::entero($post['id_tipoempleado'] ?? 0),
            'salario'         => Sanitizacion::decimal($post['salario'] ?? 0),
            'fecha_inicio'    => Sanitizacion::fecha($post['fecha_inicio'] ?? null),
            'fecha_fin'       => Sanitizacion::fecha($post['fecha_fin'] ?? null)
        ];

        // -----------------------------
        // Validación
        // -----------------------------
        $errores = Validacion::validarPerfilLaboral($datos);

        if (!empty($errores)) {
            return [
                'ok' => false,
                'errores' => $errores
            ];
        }

        // -----------------------------
        // Firma Digital
        // -----------------------------
        $datos['firma'] = FirmaDigital::generarFirma(
            $datos['salario'],
            $datos['codigo_empleado'],
            $datos['id_tipoempleado'],
            $datos['id_ocupacion'],
            $datos['fecha_inicio']
        );

        // -----------------------------
        // Guardar
        // -----------------------------
        try {

            PerfilLaboral::crear($datos);

            return [
                'ok' => true,
                'mensaje' => 'Perfil laboral registrado correctamente.'
            ];

        } catch (Exception $e) {

            return [
                'ok' => false,
                'errores' => [
                    'bd' => $e->getMessage()
                ]
            ];

        }
    }

    /**
     * Obtiene un perfil por código de empleado.
     */
    public static function buscar(int $codigoEmpleado): array|false
    {
        return PerfilLaboral::obtenerPorCodigo($codigoEmpleado);
    }

    /**
     * Obtiene todos los perfiles laborales.
     */
    public static function listar(): array
    {
        return PerfilLaboral::obtenerTodos();
    }

    /**
     * Verifica la integridad de un registro.
     */
    public static function verificarIntegridad(array $perfil): bool
    {
        return FirmaDigital::verificarFirma(
            (float)$perfil['Salario'],
            (int)$perfil['CodigoEmpleado'],
            (int)$perfil['id_tipoempleado'],
            (int)$perfil['id_ocupacion'],
            $perfil['FechaInicio'],
            $perfil['Firma']
        );
    }
}