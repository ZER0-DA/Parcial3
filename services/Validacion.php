<?php

/**
 * Clase Validacion
 * -----------------
 * Validación de los datos del lado de PHP mediante métodos estáticos.
 *
 * Cada método devuelve:
 *  - true si el dato es válido.
 *  - Un string con el mensaje de error si no lo es.
 */
class Validacion
{
    // ---------------------------------------------------------------
    // Validaciones individuales — Colaborador
    // ---------------------------------------------------------------

    /**
     * Identidad panameña (validación flexible).
     */
    public static function identidad(string $valor): bool|string
    {
        $valor = trim($valor);

        if ($valor === '') {
            return 'La identidad es obligatoria.';
        }

        if (!preg_match('/^[A-Za-z0-9\-]{4,20}$/', $valor)) {
            return 'La identidad tiene un formato inválido.';
        }

        return true;
    }

    /**
     * Nombre / Apellido.
     */
    public static function nombreOApellido(string $valor, string $etiqueta = 'El campo'): bool|string
    {
        $valor = trim($valor);

        if ($valor === '') {
            return "$etiqueta es obligatorio.";
        }

        if (mb_strlen($valor) < 2) {
            return "$etiqueta debe tener al menos 2 caracteres.";
        }

        if (!preg_match("/^[\p{L}\s'-]+$/u", $valor)) {
            return "$etiqueta solo debe contener letras.";
        }

        return true;
    }

    /**
     * Edad.
     */
    public static function edad(int $valor): bool|string
    {
        if ($valor < 18 || $valor > 80) {
            return 'La edad debe estar entre 18 y 80 años.';
        }

        return true;
    }

    /**
     * Validación para selects.
     */
    public static function catalogoSeleccionado(int $valor, string $etiqueta = 'Este campo'): bool|string
    {
        if ($valor <= 0) {
            return "$etiqueta debe ser seleccionado.";
        }

        return true;
    }

    /**
     * Correo.
     */
    public static function correo(string $valor): bool|string
    {
        $valor = trim($valor);

        if ($valor === '') {
            return 'El correo es obligatorio.';
        }

        if (!filter_var($valor, FILTER_VALIDATE_EMAIL)) {
            return 'El correo no tiene un formato válido.';
        }

        return true;
    }

    /**
     * Celular panameño.
     */
    public static function celular(string $valor): bool|string
    {
        $valor = trim($valor);

        if (!preg_match('/^[67][0-9]{7}$/', $valor)) {
            return 'El celular debe tener 8 dígitos y comenzar con 6 o 7.';
        }

        return true;
    }

    // ---------------------------------------------------------------
    // Validaciones individuales — Perfil Laboral
    // ---------------------------------------------------------------

    /**
     * Salario.
     */
    public static function salario(float $valor): bool|string
    {
        if ($valor <= 0) {
            return 'El salario debe ser mayor a 0.';
        }

        if ($valor > 100000) {
            return 'El salario ingresado parece incorrecto.';
        }

        return true;
    }

    /**
     * Fecha de inicio.
     */
    public static function fechaInicio(?string $valor): bool|string
    {
        if (empty($valor)) {
            return 'La fecha de inicio es obligatoria.';
        }

        if (!self::esFechaValida($valor)) {
            return 'La fecha de inicio no es válida.';
        }

        return true;
    }

    /**
     * Fecha de fin.
     */
    public static function fechaFin(?string $fechaFin, ?string $fechaInicio): bool|string
    {
        if (empty($fechaFin)) {
            return true;
        }

        if (!self::esFechaValida($fechaFin)) {
            return 'La fecha de fin no es válida.';
        }

        if (!empty($fechaInicio) && strtotime($fechaFin) < strtotime($fechaInicio)) {
            return 'La fecha de fin no puede ser anterior a la fecha de inicio.';
        }

        return true;
    }

    /**
     * Valida formato YYYY-MM-DD y que la fecha exista.
     */
    private static function esFechaValida(string $fecha): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            return false;
        }

        $partes = explode('-', $fecha);

        [$anio, $mes, $dia] = $partes;

        return checkdate((int)$mes, (int)$dia, (int)$anio);
    }

    // ---------------------------------------------------------------
    // Validación completa de Colaborador
    // ---------------------------------------------------------------

    public static function validarColaborador(array $datos): array
    {
        $errores = [];

        $chequeos = [
            'identidad'     => self::identidad($datos['identidad'] ?? ''),
            'nombre'        => self::nombreOApellido($datos['nombre'] ?? '', 'El nombre'),
            'apellido'      => self::nombreOApellido($datos['apellido'] ?? '', 'El apellido'),
            'edad'          => self::edad((int)($datos['edad'] ?? 0)),
            'id_tiposangre' => self::catalogoSeleccionado((int)($datos['id_tiposangre'] ?? 0), 'El tipo de sangre'),
            'id_sexo'       => self::catalogoSeleccionado((int)($datos['id_sexo'] ?? 0), 'El sexo'),
            'nacionalidad'  => self::nombreOApellido($datos['nacionalidad'] ?? '', 'La nacionalidad'),
            'id_ruta'       => self::catalogoSeleccionado((int)($datos['id_ruta'] ?? 0), 'La ruta'),
            'correo'        => self::correo($datos['correo'] ?? ''),
            'celular'       => self::celular($datos['celular'] ?? ''),
        ];

        foreach ($chequeos as $campo => $resultado) {
            if ($resultado !== true) {
                $errores[$campo] = $resultado;
            }
        }

        return $errores;
    }

    // ---------------------------------------------------------------
    // Validación completa de Perfil Laboral
    // ---------------------------------------------------------------

    public static function validarPerfilLaboral(array $datos): array
    {
        $errores = [];

        $chequeos = [
            'codigo_empleado' => self::catalogoSeleccionado((int)($datos['codigo_empleado'] ?? 0), 'El colaborador'),
            'id_ocupacion'    => self::catalogoSeleccionado((int)($datos['id_ocupacion'] ?? 0), 'La ocupación'),
            'id_tipoempleado' => self::catalogoSeleccionado((int)($datos['id_tipoempleado'] ?? 0), 'El tipo de planilla'),
            'salario'         => self::salario((float)($datos['salario'] ?? 0)),
            'fecha_inicio'    => self::fechaInicio($datos['fecha_inicio'] ?? null),
            'fecha_fin'       => self::fechaFin(
                $datos['fecha_fin'] ?? null,
                $datos['fecha_inicio'] ?? null
            ),
        ];

        foreach ($chequeos as $campo => $resultado) {
            if ($resultado !== true) {
                $errores[$campo] = $resultado;
            }
        }

        return $errores;
    }
}