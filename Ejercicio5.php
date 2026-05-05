<?php
//Lista de productos 
$productos = [
    " Monitor " => 1800,
    " Auriculares " => 1500,
    " Teclado " => 1600,
    " Mouse " => 1000,
];
$total = 0;
foreach ($productos as $nombre => $precio) {
    echo " producto: " . $nombre . " - precio: $" . $precio;
    $total += $precio;
    
}
echo " total de productos: $" . $total;
?>