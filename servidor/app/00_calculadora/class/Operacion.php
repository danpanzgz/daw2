
<?php

class Operacion
{
    private float $op1;
    private float $op2;
    private string $operador;

    public function __construct(
        float|string $op1,
        ?float $op2 = null,
        ?string $operador = null
    ) {
        if (is_string($op1)) {
            if (!preg_match(
                '/^\s*(-?\d+(?:\.\d+)?)\s*([+\-*\/])\s*(-?\d+(?:\.\d+)?)\s*$/',
                $op1,
                $datos
            )) {
                throw new Exception("Operación no válida");
            }

            $this->op1 = (float) $datos[1];
            $this->operador = $datos[2];
            $this->op2 = (float) $datos[3];

        } else {
            if ($op2 === null || $operador === null ||
                !in_array($operador, ['+', '-', '*', '/'])) {
                throw new Exception("Faltan datos de la operación");
            }

            $this->op1 = $op1;
            $this->op2 = $op2;
            $this->operador = $operador;
        }
    }

    public function calcular(): float
    {
        switch ($this->operador) {
            case '+':
                return $this->op1 + $this->op2;

            case '-':
                return $this->op1 - $this->op2;

            case '*':
                return $this->op1 * $this->op2;

            case '/':
                if ($this->op2 == 0) {
                    throw new Exception("No se puede dividir entre cero");
                }

                return $this->op1 / $this->op2;
        }

        throw new Exception("Operador no válido");
    }

    public function __toString(): string
    {
        return "$this->op1 $this->operador $this->op2";
    }
}
