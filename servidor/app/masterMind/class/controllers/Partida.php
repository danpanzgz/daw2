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
        $html = "<div class='jugada'>";

        $html .= "<div class='colores'>";

        foreach ($datos["combinacion"] as $color) {
            $color_seguro = htmlspecialchars($color, ENT_QUOTES, "UTF-8");

            $html .= "<span class='color'>$color_seguro</span>";
        }

        $html .= "</div>";

        $html .= "<p>Aciertos de posición: "
            . $datos["aciertos_posicion"] . "</p>";

        $html .= "<p>Aciertos de color: "
            . $datos["aciertos_color"] . "</p>";

        $html .= "</div>";

        return $html;
    }

    // Recupera todas las jugadas y genera el historial HTML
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

    // Reinicia el historial de la partida
    public static function resetear_partida(): void
    {
        unset($_SESSION["historico"]);
    }
}