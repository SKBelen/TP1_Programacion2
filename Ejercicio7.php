<?php
//Calculo de descuento
function calcularDescuento($precio) {
    $descuento = $precio * 0.10;
    $precioFinal = $precio - $descuento;

    return $precioFinal;
}

$precioOriginal = 2000 ;
$precioConDescuento = calcularDescuento($precioOriginal);
echo " Precio original: $ " . $precioOriginal;
echo " Precio con descuento: $ " . $precioConDescuento;
?>