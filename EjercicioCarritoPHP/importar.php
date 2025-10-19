<?php
include("conexion.php");

//----- COmo no habiamos dado de como manejar archios CSV con PHP lo he mirado por internet y he econtrado este ejemplo usando fopen y fgetcsv

//Vemos si el archivos tiene la extension de csv y que lo deja subir a la web
if ($_FILES["archivo_csv"]["error"] == 0) 
{
    //Se abre el csv
    $archivo = fopen($_FILES["archivo_csv"]["tmp_name"], "r");

    //Con el bucle while se lee línea por línea el csv
    while (($datos = fgetcsv($archivo)) !== false) 
    {
        if (count($datos) >= 2) 
        {
            $nombre = $datos[0];
            $precio = $datos[1];

            //Miramos de que las columnas de nombre y precio no esten vacias
            if ($nombre != "" && $precio != "") 
            {

                //Miramos si ya existe ne la BD los objetos
                $consulta = "SELECT * FROM articulos WHERE nombre='$nombre'";
                $resultado = mysqli_query($conexion, $consulta);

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
        }
    }
    //Y cerramos el CSV cuando hayamos terminado d leer los objetos 
    fclose($archivo);
}

header("Location: carrito.php");
?>
