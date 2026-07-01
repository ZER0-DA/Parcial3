<?php

class FirmaDigital
{
    /**
     * Clave secreta utilizada para la firma HMAC.
     * En un sistema real debería almacenarse fuera del código.
     */
    private const CLAVE = 'UTP_Parcial_2026_iTECH_Contrataciones';

    /**
     * Genera la firma de los datos sensibles.
     */
    public static function generarFirma(
        float $salario,
        int $codigoEmpleado,
        int $tipoEmpleado,
        int $ocupacion,
        string $fechaInicio
    ): string {

        $datos = implode('|', [
            number_format($salario, 2, '.', ''),
            $codigoEmpleado,
            $tipoEmpleado,
            $ocupacion,
            $fechaInicio
        ]);

        return hash_hmac('sha256', $datos, self::CLAVE);
    }

    /**
     * Verifica si la firma sigue siendo válida.
     */
    public static function verificarFirma(
        float $salario,
        int $codigoEmpleado,
        int $tipoEmpleado,
        int $ocupacion,
        string $fechaInicio,
        string $firmaGuardada
    ): bool {

        $firmaNueva = self::generarFirma(
            $salario,
            $codigoEmpleado,
            $tipoEmpleado,
            $ocupacion,
            $fechaInicio
        );

        return hash_equals($firmaGuardada, $firmaNueva);
    }
}