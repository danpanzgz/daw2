<?php


function label_producto(string $label): string
{
    $len = mb_strlen($label);
    $s = match ($label[$len - 1]) {
        's' => "",
        'a', 'e', 'i', 'o', 'u' => "s",
        'á', 'é', 'í', 'ó', 'ú' => "s",
        default => "es",
    };
    $label = ucwords($label);
    return "$label$s";
}

function get_formulario_tienda(array $productos): string
{
    $form = "";
    foreach ($productos as $producto => $detalle) {
        $label_producto = label_producto($producto);
        $form .= <<<FIN
<div class="form-group">
<label id="$producto">$label_producto</label>
<input type="text" name="productos[$producto]" id="">
</div>

FIN;

    }
    return $form;
}


function valida_cantidad (string $cantidad):bool{
    return is_numeric($cantidad)&&$cantidad>0;
}
function get_factura(array $productos, array $compra): string
{
    $factura = "";
    $total=0;
    foreach ($compra as $producto => $unidades_compradas) {
        if (!valida_cantidad($unidades_compradas)) continue;

        $precio = $productos[$producto]['precio'];
        $stock = $productos[$producto]['unidades'];
        $unidades_compradas = $unidades_compradas > $stock ? $stock : $unidades_compradas;
        $subtotal = $unidades_compradas * $precio;
        $s = $unidades_compradas > 1 ? "es" : "";
        $factura .= "<div> $unidades_compradas unidad$s de $producto a $precio = $subtotal € </div>";
        $total += $subtotal;
    }
    $factura .="<hr><h1>Total a pagar <strong> $total € </strong></h1>";
    return $factura;
}

function get_informe (array $productos, array $compra): string{
    $informe="";
    foreach ($compra as $producto => $cantidad) {
        $cantidad = valida_cantidad($cantidad) ? $cantidad : 0;
        $stock = $productos[$producto]['unidades'];
        $cantidad = $cantidad > $stock ? $stock : $cantidad;
        $stock -= $cantidad;
        $informe .= "<h2> De $producto quedan $stock unidades</h2>";
    }
    return $informe;
}