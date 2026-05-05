<?php
// Funcion de validacion
function validarNumero($numero) {
    if ($numero > 0) {
        return "El número es positivo";
    }
    elseif ($numero < 0) {
        return "El número es negativo";
    }
    else {
        return "El número es cero";
    }
}

$resultado = validarNumero(-5);
echo $resultado;
?>