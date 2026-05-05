<?php
//Control de invitados
$nombre = "Juan";
$edad = 20;
if ($edad < 0) {
    echo "Error: la edad ingresada no es válida.";
}
elseif ($edad >= 18) {
    echo "Bienvenido al evento, " . $nombre . "!";
}
else {
    echo "Acceso denegado. Debes ser mayor de 18 años.";
}
?>