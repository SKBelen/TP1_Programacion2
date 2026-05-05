<?php 
//Evaluador de gastos 
$presupuesto = 5000;
$precioProducto = 4200;
$costoEnvio = 600;
$total = $precioProducto + $costoEnvio;

if ($total <= $precioProducto) {
    echo "La compra es posible. total:  $" . $total;
} else {
    $faltante = $total - $presupuesto;
    echo "No alcanza el dinero. Faltan $" . $faltante;
}
?>