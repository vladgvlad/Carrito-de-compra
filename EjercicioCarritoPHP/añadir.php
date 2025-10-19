<?php
include("conexion.php");

//Enviamos el nombre y el precio del obejto a la BD
if (isset($_POST["nombre"]) && isset($_POST["precio"])) 
{
    $nombre = $_POST["nombre"];
    $precio = $_POST["precio"];

    //Se busca si ya existe en la BD
    $sql = "SELECT * FROM articulos WHERE nombre='$nombre'";
    $resultado = mysqli_query($conexion, $sql);

    //Si existe ese objeto se le actualiza el precio
    if (mysqli_num_rows($resultado) > 0) 
    {
        //Con esta conuslta se le actualiza el precio
        $sql = "UPDATE articulos SET precio=$precio WHERE nombre='$nombre'";
        mysqli_query($conexion, $sql);
    }
    // Si no existe lo añadimos
    else 
    {
        $sql = "INSERT INTO articulos (nombre, precio) VALUES ('$nombre', $precio)";
        mysqli_query($conexion, $sql);
    }
}

header("Location: carrito.php");
?>
