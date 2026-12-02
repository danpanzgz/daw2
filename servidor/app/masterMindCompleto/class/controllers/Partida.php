<?php
namespace Utils\Controllers;

class Partida
{
    // Guarda una jugada en la sesión
    public static function guardar_jugada(array $datos): string
    {
        if (!isset($_SESSION["historico"])) {
            $_SESSION["historico"] = [];
        }

        $_SESSION["historico"][] = $datos;

        return self::get_html_jugada($datos);
    }

    // Genera el HTML de una jugada

    private static function get_html_jugada(array $datos): string
    {
        $html = "<div class='resumen-jugada'>";

        $html .= "<div class='flex gap-3 justify-center mb-4'>";

        foreach ($datos["combinacion"] as $color) {

            $color_seguro = htmlspecialchars($color, ENT_QUOTES, "UTF-8");

            $html .= "<span class='ficha $color_seguro'></span>";
        }

        $html .= "</div>";

        $html .= "<div class='flex gap-3 justify-center'>";

        $html .= "<p>Aciertos de posición: ";
        $html .= "<span class='acierto-posicion'>";
        $html .= $datos["aciertos_posicion"];
        $html .= "</span></p>";

        $html .= "<p>Aciertos de color: ";
        $html .= "<span class='acierto-color'>";
        $html .= $datos["aciertos_color"];
        $html .= "</span></p>";

        $html .= "</div>";

        $html .= "</div>";

        return $html;
    }


    // Recupera todas las jugadas
    public static function get_historico_jugadas_html(): string
    {
        $html = "";

        if (!isset($_SESSION["historico"])) {
            return $html;
        }

        foreach ($_SESSION["historico"] as $datos) {
            $html .= self::get_html_jugada($datos);
        }

        return $html;
    }

    // Reinicia el historial
    public static function resetear_partida(): void
    {
        unset($_SESSION["historico"]);
    }
}
