<?php

namespace App\Services;

class CalculadorPrecioService
{
    public static function calcular($ancho, $alto, $precio_m2, $precio_facia, $usa_facia, $precio_instalacion)
    {
        $area = $ancho * $alto;
        $base = $area * $precio_m2;
        $facia = $usa_facia ? $ancho * $precio_facia : 0;
        return $base + $facia + $precio_instalacion;
    }
}
