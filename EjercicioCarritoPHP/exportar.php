<?php
include("conexion.php");

//----- COmo no habiamos dado de como manejar archios CSV con PHP lo he mirado por internet y he econtrado este ejemplo

//Ponemos de que queremos exportar los objetos del carrito a un archivo con la extensión CSV
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=articulos.csv");

//Se abre el fichero para poder escribir los objetos 
$archivo = fopen("php://output", "w");
fputcsv($archivo, array("Nombre", "Precio"));

//Se entra en la base de datos para seleccionar todos los obejtos (sus nombres y precios)
$sql = "SELECT nombre, precio FROM articulos";
$resultado = mysqli_query($conexion, $sql);

//Con el bucle while se va recorriendo las líneas y se esciben en el archivo CSV
while ($fila = mysqli_fetch_assoc($resultado)) 
{
    fputcsv($archivo, array($fila["nombre"], $fila["precio"]));
}

//Se cierra el archivo y se descarga
fclose($archivo);
?>
