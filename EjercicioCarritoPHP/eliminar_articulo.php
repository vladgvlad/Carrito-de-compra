<?php
include("conexion.php");

//Se activa al pulsar el icono de la Papelera en el objeto
if (isset($_GET["codigo"])) 
{
    //Se guarda el código del objeto para eliminar
    $codigo = $_GET["codigo"];

    //Consulta SQL para borrar objeot del carrito y de la BD
    $sql = "DELETE FROM articulos WHERE codigo=$codigo";
    mysqli_query($conexion, $sql);
}

header("Location: carrito.php");
?>
