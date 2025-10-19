<?php
//Conexión a la BD
$conexion = mysqli_connect("localhost", "root", "", "carrito");
if (!$conexion) 

//Si no nos deja conectarse, saldra Error y con el Die se corta la conexión
{
    die("Error: ". mysqli_connect_error());
}
?>
 