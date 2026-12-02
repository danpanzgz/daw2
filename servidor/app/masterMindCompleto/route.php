
<?php

use Utils\Controllers\Clave;
use Utils\Controllers\Jugada;
use Utils\Controllers\Partida;

$opcion = $_POST["submit"] ?? "";

$ver_ocultar_clave = $_SESSION["ver_ocultar_clave"] ?? "Ver Clave";

$html_clave = "";
$html_jugada_actual = "";
$html_historico = "";


// Recuperar el histórico en cada petición
$html_historico = Partida::get_historico_jugadas_html();

// Recuperar la clave si está visible
if ($ver_ocultar_clave === "Ocultar Clave") {
    $html_clave = Clave::get_html_clave();
}

$view = "layout";


switch ($opcion) {

    case "Empezar":
        break;

    case "Ver Clave":
        $ver_ocultar_clave = "Ocultar Clave";
        $_SESSION["ver_ocultar_clave"] = $ver_ocultar_clave;
        $html_clave = Clave::get_html_clave();
        break;

    case "Ocultar Clave":
        $ver_ocultar_clave = "Ver Clave";
        $_SESSION["ver_ocultar_clave"] = $ver_ocultar_clave;
        $html_clave = "";
        break;

    case "Resetear clave":
        unset($_SESSION["clave"]);
        Partida::resetear_partida();
        Clave::get_clave();

        $_SESSION["ver_ocultar_clave"] = "Ver Clave";
        $ver_ocultar_clave = "Ver Clave";

        $html_historico = "";

        $mensaje_js = "Se ha restablecido la clave";
        $titulo_js = "Resetear Clave";
        break;

    case "Jugar":
        $combinacion = $_POST["combinacion"] ?? [];

        $jugada = new Jugada($combinacion);

        if ($jugada->validar_jugar()) {

            $jugada->jugar();
            $jugada->save_jugada();

            $html_historico = Partida::get_historico_jugadas_html();

        } else {
            $mensaje_js = "No has seleccionado 4 colores válidos";
            $titulo_js = "Jugada Incorrecta";
        }

        break;

    default:
        $view = "presentacion";
        break;
}

?>
