<?php

require_once __DIR__ . '/../config/Database.php';

class Colaborador
{
    // Inserta un nuevo colaborador. Devuelve el CodigoEmpleado generado.
    public static function crear(array $datos): string
    {
        $sql = "INSERT INTO Colaborador 
                (Identidad, Nombre, Apellido, Edad, id_tiposangre, id_sexo, Nacionalidad, id_ruta, Correo, Celular)
                VALUES 
                (:identidad, :nombre, :apellido, :edad, :id_tiposangre, :id_sexo, :nacionalidad, :id_ruta, :correo, :celular)";

        return Database::insertar($sql, [
            ':identidad'     => $datos['identidad'],
            ':nombre'        => $datos['nombre'],
            ':apellido'      => $datos['apellido'],
            ':edad'          => $datos['edad'],
            ':id_tiposangre' => $datos['id_tiposangre'],
            ':id_sexo'       => $datos['id_sexo'],
            ':nacionalidad'  => $datos['nacionalidad'],
            ':id_ruta'       => $datos['id_ruta'],
            ':correo'        => $datos['correo'],
            ':celular'       => $datos['celular'],
        ]);
    }

    // Devuelve un colaborador por su CodigoEmpleado
    public static function obtenerPorCodigo(int $codigoEmpleado): array|false
    {
        $sql = "SELECT * FROM Colaborador WHERE CodigoEmpleado = :codigo";
        return Database::obtenerUno($sql, [':codigo' => $codigoEmpleado]);
    }

    // Devuelve un colaborador por su Identidad (cédula)
    public static function obtenerPorIdentidad(string $identidad): array|false
    {
        $sql = "SELECT * FROM Colaborador WHERE Identidad = :identidad";
        return Database::obtenerUno($sql, [':identidad' => $identidad]);
    }

    // Devuelve todos los colaboradores con nombres de catálogo ya resueltos (para el reporte)
    public static function obtenerTodosConDetalle(): array
    {
        $sql = "SELECT 
                    c.CodigoEmpleado, c.Identidad, c.Nombre, c.Apellido, c.Edad,
                    ts.Nombre AS TipoSangre,
                    s.nombre AS Sexo,
                    c.Nacionalidad,
                    r.Nombre AS Ruta,
                    c.Correo, c.Celular, c.Fecha_registro
                FROM Colaborador c
                JOIN tiposangre ts ON c.id_tiposangre = ts.id
                JOIN cat_sexo s ON c.id_sexo = s.id
                JOIN cat_rutas r ON c.id_ruta = r.id
                ORDER BY c.CodigoEmpleado DESC";

        return Database::obtenerTodos($sql);
    }

    // Verifica si ya existe una identidad, correo o celular (para validar duplicados antes de insertar)
    public static function existeDuplicado(string $identidad, string $correo, string $celular): bool
    {
        $sql = "SELECT COUNT(*) as total FROM Colaborador 
                WHERE Identidad = :identidad OR Correo = :correo OR Celular = :celular";

        $resultado = Database::obtenerUno($sql, [
            ':identidad' => $identidad,
            ':correo'    => $correo,
            ':celular'   => $celular,
        ]);

        return $resultado['total'] > 0;
    }
}