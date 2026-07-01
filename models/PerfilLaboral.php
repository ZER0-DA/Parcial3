<?php

require_once __DIR__ . '/../config/Database.php';

class PerfilLaboral
{
    /**
     * Crea un perfil laboral.
     */
    public static function crear(array $datos): bool
    {
        $sql = "INSERT INTO PerfilLaboral
                (
                    CodigoEmpleado,
                    id_ocupacion,
                    id_tipoempleado,
                    Salario,
                    FechaInicio,
                    FechaFin,
                    Firma
                )
                VALUES
                (
                    :codigo,
                    :ocupacion,
                    :tipo,
                    :salario,
                    :inicio,
                    :fin,
                    :firma
                )";

        return Database::ejecutar($sql, [
            ':codigo'    => $datos['codigo_empleado'],
            ':ocupacion' => $datos['id_ocupacion'],
            ':tipo'      => $datos['id_tipoempleado'],
            ':salario'   => $datos['salario'],
            ':inicio'    => $datos['fecha_inicio'],
            ':fin'       => $datos['fecha_fin'],
            ':firma'     => $datos['firma']
        ]);
    }

    /**
     * Devuelve el perfil laboral de un colaborador.
     */
    public static function obtenerPorCodigo(int $codigoEmpleado): array|false
    {
        $sql = "SELECT *
                FROM PerfilLaboral
                WHERE CodigoEmpleado = :codigo";

        return Database::obtenerUno($sql, [
            ':codigo' => $codigoEmpleado
        ]);
    }

    /**
     * Reporte completo.
     */
    public static function obtenerTodos(): array
    {
        $sql = "SELECT
                    p.*,
                    c.Nombre,
                    c.Apellido,
                    o.Nombre AS Ocupacion,
                    t.Nombre AS TipoEmpleado
                FROM PerfilLaboral p
                INNER JOIN Colaborador c
                    ON p.CodigoEmpleado = c.CodigoEmpleado
                INNER JOIN cat_ocupacion o
                    ON p.id_ocupacion = o.id
                INNER JOIN cat_tipoempleado t
                    ON p.id_tipoempleado = t.id
                ORDER BY p.CodigoEmpleado DESC";

        return Database::obtenerTodos($sql);
    }
}