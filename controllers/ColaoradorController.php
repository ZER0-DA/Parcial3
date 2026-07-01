<?php

require_once __DIR__ . '/../models/Colaborador.php';
require_once __DIR__ . '/../services/Sanitizacion.php';
require_once __DIR__ . '/../services/Validacion.php';

class ColaboradorController
{
    /**
     * Registra un colaborador.
     */
    public static function guardar(array $post): array
    {
        // -----------------------------
        // Sanitización
        // -----------------------------
        $datos = [
            'identidad'     => Sanitizacion::texto($post['identidad'] ?? ''),
            'nombre'        => Sanitizacion::nombre($post['nombre'] ?? ''),
            'apellido'      => Sanitizacion::nombre($post['apellido'] ?? ''),
            'edad'          => Sanitizacion::entero($post['edad'] ?? 0),
            'id_tiposangre' => Sanitizacion::entero($post['id_tiposangre'] ?? 0),
            'id_sexo'       => Sanitizacion::entero($post['id_sexo'] ?? 0),
            'nacionalidad'  => Sanitizacion::nombre($post['nacionalidad'] ?? ''),
            'id_ruta'       => Sanitizacion::entero($post['id_ruta'] ?? 0),
            'correo'        => Sanitizacion::correo($post['correo'] ?? ''),
            'celular'       => Sanitizacion::telefono($post['celular'] ?? '')
        ];

        // -----------------------------
        // Validación
        // -----------------------------
        $errores = Validacion::validarColaborador($datos);

        if (!empty($errores)) {
            return [
                'ok' => false,
                'errores' => $errores
            ];
        }

        // -----------------------------
        // Verificar duplicados
        // -----------------------------
        if (Colaborador::existeDuplicado(
            $datos['identidad'],
            $datos['correo'],
            $datos['celular']
        )) {

            return [
                'ok' => false,
                'errores' => [
                    'duplicado' => 'Ya existe un colaborador con esa identidad, correo o celular.'
                ]
            ];
        }

        // -----------------------------
        // Guardar
        // -----------------------------
        try {

            $codigoEmpleado = Colaborador::crear($datos);

            return [
                'ok' => true,
                'codigoEmpleado' => $codigoEmpleado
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
     * Buscar colaborador por código.
     */
    public static function buscarPorCodigo(int $codigoEmpleado): array|false
    {
        return Colaborador::obtenerPorCodigo($codigoEmpleado);
    }

    /**
     * Buscar por identidad.
     */
    public static function buscarPorIdentidad(string $identidad): array|false
    {
        return Colaborador::obtenerPorIdentidad($identidad);
    }

    /**
     * Listado para reportes.
     */
    public static function listar(): array
    {
        return Colaborador::obtenerTodosConDetalle();
    }
}