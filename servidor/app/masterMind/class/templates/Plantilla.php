<?php

namespace Utils\Templates;

use Utils\Controllers\Clave;

class Plantilla
{
    static public function get_form_jugadores(){
        $colores = Clave::COLORES;
        $html="";
        for ($n = 0; $n < 4; $n++) {

            $html .= "<div class='flex flex-col gap-2'>";

            $html .= "<select id='color$n' name='combinacion[]' 
            class='select select-bordered' onchange='cambiarColor($n)'>";

            foreach ($colores as $color) {
                $html .= "<option value='$color'>$color</option>";
            }

            $html .= "</select>";

            $html .= "</div>";
        }

        return $html;
    }

}