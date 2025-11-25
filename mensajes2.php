<?php
$nombre = $_POST['nombre'];
$mensaje = $_POST['mensaje'];

// GUARDA LOS DATOS EN UN ARCHIVO
file_put_contents("mensajes.txt", "$nombre|$mensaje\n", FILE_APPEND);

header("Location: registros.php");
?>
