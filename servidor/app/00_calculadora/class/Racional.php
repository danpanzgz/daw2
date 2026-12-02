
<?php

class Racional
{
    private int $num;

    private int $den {
        set => $value == 0
            ? throw new Exception("Denominador no válido")
            : $value;
    }

    public float $value {
        get => $this->num / $this->den;
    }

    public function __construct(int|string $num = 1, int $den = 1)
    {
        if (is_string($num)) {
            $datos = explode("/", $num);

            if (count($datos) > 2 || !is_numeric($datos[0]) ||
                (isset($datos[1]) && !is_numeric($datos[1]))) {
                throw new Exception("Fracción no válida");
            }

            $num = (int) $datos[0];
            $den = (int) ($datos[1] ?? 1);
        }

        $this->num = $num;
        $this->den = $den;
    }

    public function __toString(): string
    {
        return "$this->num/$this->den";
    }

    public function sumar(Racional $op1): Racional
    {
        $num = $this->num * $op1->den +
            $this->den * $op1->num;

        $den = $this->den * $op1->den;

        return new Racional($num, $den);
    }

    public function restar(Racional $op1): Racional
    {
        $num = $this->num * $op1->den -
            $this->den * $op1->num;

        $den = $this->den * $op1->den;

        return new Racional($num, $den);
    }

    public function multiplicar(Racional $op1): Racional
    {
        $num = $this->num * $op1->num;
        $den = $this->den * $op1->den;

        return new Racional($num, $den);
    }

    public function dividir(Racional $op1): Racional
    {
        if ($op1->num == 0) {
            throw new Exception("No se puede dividir entre cero");
        }

        $num = $this->num * $op1->den;
        $den = $this->den * $op1->num;

        return new Racional($num, $den);
    }
}
