<?php

namespace Utils\Controllers;

class Jugada
{
    private array $combinacion;
    private int $aciertos_posicion = 0;
    private int $aciertos_color = 0;

    public function __construct(array $combinacion)
    {
        $this->combinacion = $combinacion;
    }

    // Comprueba que la jugada tenga cuatro colores válidos
    public function validar_jugar(): bool
    {
        if (count($this->combinacion) !== 4) {
            return false;
        }

        foreach ($this->combinacion as $color) {
            if (!in_array($color, Clave::COLORES, true)) {
                return false;
            }
        }

        return true;
    }

    // Compara la jugada con la clave secreta
    public function jugar(): void
    {
        $clave = Clave::get_clave();

        $colores_clave = [];
        $colores_jugada = [];

        // Primero contamos los aciertos de posición
        foreach ($this->combinacion as $i => $color) {

            if ($color === $clave[$i]) {
                $this->aciertos_posicion++;
            } else {
                $colores_clave[] = $clave[$i];
                $colores_jugada[] = $color;
            }
        }

        // Después comprobamos los colores en posición incorrecta
        foreach ($colores_jugada as $color) {

            $posicion = array_search($color, $colores_clave, true);

            if ($posicion !== false) {
                $this->aciertos_color++;

                // Eliminamos el color encontrado para no contarlo dos veces
                unset($colores_clave[$posicion]);
            }
        }
    }

    // Guarda la jugada en el historial
    public function save_jugada(): string
    {
        $datos = [
            "combinacion" => $this->combinacion,
            "aciertos_posicion" => $this->aciertos_posicion,
            "aciertos_color" => $this->aciertos_color
        ];

        return Partida::guardar_jugada($datos);
    }
}