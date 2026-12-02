
<?php

require_once "./class/Operacion.php";
require_once "./class/Racional.php";

$resultado = null;
$operacionTexto = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    try {

        $modo = $_POST["modo"];
        $operador = $_POST["operador"];
        $num1 = trim($_POST["num1"]);
        $num2 = trim($_POST["num2"]);

        if ($num1 === "" || $num2 === "") {
            throw new Exception("Introduce los dos números");
        }

        if ($modo == "real") {

            if (!is_numeric($num1) || !is_numeric($num2)) {
                throw new Exception("Introduce números válidos");
            }

            $op1 = new Operacion(
                (int) $num1,
                (int) $num2,
                $operador
            );

            $resultado = $op1->calcular();
            $operacionTexto = $op1;

        } elseif ($modo == "racional") {

            $op1 = new Racional($num1);
            $op2 = new Racional($num2);

            $operacionTexto = "$op1 $operador $op2";

            switch ($operador) {

                case '+':
                    $resultado = $op1->sumar($op2);
                    break;

                case '-':
                    $resultado = $op1->restar($op2);
                    break;

                case '*':
                    $resultado = $op1->multiplicar($op2);
                    break;

                case '/':
                    $resultado = $op1->dividir($op2);
                    break;

                default:
                    throw new Exception("Operador no válido");
            }

        } else {
            throw new Exception("Modo no válido");
        }

    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora PHP</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 40px;
        }

        .calculadora {
            background: white;
            max-width: 400px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
        }

        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            box-sizing: border-box;
        }

        button {
            background: #222;
            color: white;
            border: none;
            cursor: pointer;
        }

        .resultado {
            background: #e8f5e9;
            padding: 15px;
            margin-top: 15px;
        }

        .error {
            background: #ffdddd;
            padding: 15px;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="calculadora">

    <h1>Calculadora PHP</h1>

    <form method="POST">

        <label>Tipo de cálculo</label>

        <select name="modo">
            <option value="real">Números reales</option>
            <option value="racional">Números racionales</option>
        </select>

        <label>Primer número</label>
        <input type="text" name="num1"
               placeholder="Ejemplo: 10 o 3/2" required>

        <label>Operador</label>

        <select name="operador">
            <option value="+">Sumar (+)</option>
            <option value="-">Restar (-)</option>
            <option value="*">Multiplicar (*)</option>
            <option value="/">Dividir (/)</option>
        </select>

        <label>Segundo número</label>
        <input type="text" name="num2"
               placeholder="Ejemplo: 20 o 5/4" required>

        <button type="submit">Calcular</button>

    </form>

    <?php if ($resultado !== null): ?>

        <div class="resultado">

            <h3>Resultado</h3>

            <p>Operación: <?= htmlspecialchars((string)$operacionTexto) ?></p>

            <p>
                Resultado:
                <strong>
                    <?= htmlspecialchars((string)$resultado) ?>
                </strong>
            </p>

            <?php if ($resultado instanceof Racional): ?>
                <p>Valor decimal: <?= $resultado->value ?></p>
            <?php endif; ?>

        </div>

    <?php endif; ?>

    <?php if ($error != ""): ?>

        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
