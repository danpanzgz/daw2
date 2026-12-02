<?php
namespace Utils\Controllers;
class Clave {
    const COLORES=['rojo','naranja','verde','violeta','amarillo','marron','azul','rosa'];



    static public function get_clave(){
        return $_SESSION['clave']?? Clave::generar_clave();
    }

    private static function generar_clave()
{
    $colores = self::COLORES;
    shuffle($colores);

    $clave = array_slice($colores, 0, 4);

    $_SESSION['clave'] = $clave;

    return $clave;
}
}

?>
