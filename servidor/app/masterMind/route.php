<?php

use Utils\Controllers\Jugada;
use Utils\Controllers\Partida;

$opcion = $_POST["opcion"] ?? "";
var_dump($_POST);
var_dump($opcion);

$ver_ocultar_clave = $_SESSION["ver_ocultar_clave"] ?? "Ver Clave";

switch ($opcion) {

    case "Empezar":
        $view = "layout";
        break;

    case "Jugar":
        $partida = $_POST["combinacion"] ?? "";
        $jugada = new Jugada($partida);
        if ($jugada->validar_jugar()){
            $jugada->jugar();
            $html_jugada_actual = $jugada->save_jugada();
            $html_historico = Partida::get_historico_jugadas_html();
        }else{
            $mensaje_js = "No has seleccionado 4 colores";
            $titulo_js = "Jugada incorrecta";
        }
        break;

    case "Ver Clave":
        $ver_ocultar_clave = "Ocultar Clave";
        $_SESSION["ver_ocultar_clave"] = $ver_ocultar_clave;
        $view = "layout";
        break;

    case "Ocultar Clave":
        $ver_ocultar_clave = "Ver Clave";
        $_SESSION["ver_ocultar_clave"] = $ver_ocultar_clave;
        $view = "layout";
        break;

    case "Resetear Clave":
        unset($_SESSION["clave"]);
        unset($_SESSION["ver_ocultar_clave"]);
        $mensaje_js = "Se ha restablecido la clave";
        $titulo_js = "Resetear Clave";
        $ver_ocultar_clave = "Ver Clave";
        $view = "layout";
        break;

    default:
        $view = "presentacion";
}

$html_clave = "";

if ($ver_ocultar_clave === "Ocultar Clave" && isset($_SESSION["clave"])) {
    $html_clave = implode(" - ", $_SESSION["clave"]);
}