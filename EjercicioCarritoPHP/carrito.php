<?php
session_start(); 
// Conectamos con la base de datos
include("conexion.php"); 

//Pedimos a la BD que nos devuelva todos los objetos
$sql = "SELECT * FROM articulos";
$resultado = mysqli_query($conexion, $sql);

$articulos = array();
//Se recorre el array y nos muestra los objetos
while ($fila = mysqli_fetch_assoc($resultado)) 
{
    $articulos[] = $fila;
}

//Si queremos añadir un objeto al carrito
if (isset($_POST["comprar"])) 
{
    $nombre = $_POST["articulo"];
    $cantidad = $_POST["cantidad"];

    //En la BD se busca objetos con ese mismo nombre
    $sql = "SELECT codigo FROM articulos WHERE nombre='$nombre'";
    $resultado = mysqli_query($conexion, $sql);

    //Si existe dicho objeto se añade al carrito
    if ($fila = mysqli_fetch_assoc($resultado)) 
    {
        $codigo = $fila["codigo"];
        $_SESSION["carrito"][$codigo] = $cantidad;
    }

    //Y se actualiza la página
    header("Location: carrito.php");
    exit;
}

// Si arrastramos un artículo y lo soltamos en el carrito
if (isset($_GET["codigo_arrastrado"])) 
{
    $codigo = $_GET["codigo_arrastrado"];
    if (isset($_SESSION["carrito"][$codigo])) 
    {
        $_SESSION["carrito"][$codigo]++;
    } 
    else 
    {
        $_SESSION["carrito"][$codigo] = 1;
    }
    header("Location: carrito.php");
    exit;
}

//Para borrar un objeto del carrito
if (isset($_GET["borrar_del_carrito"])) 
{
    $codigo = $_GET["borrar_del_carrito"];
    unset($_SESSION["carrito"][$codigo]);

    //Al darle al boton de eliminar, se limina el objeto del carrito pero no de la BD
    header("Location: carrito.php");
    exit;
}

//Para borrar un objeto de la BD
if (isset($_GET["borrar"])) 
{
    $codigo = $_GET["borrar"];

    //Con SQL se elimina el objeto con el código de la BD
    $sql = "DELETE FROM articulos WHERE codigo=$codigo";
    mysqli_query($conexion, $sql);
    header("Location: carrito.php");
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Carrito</title>
    <link rel="stylesheet" href="carrito.css">
    <script src="carrito.js" defer></script>
</head>
<body>
<div id="contenedor_articulos">

<?php
//Sirve para borrar los objetos con un boton de papelera, lo he sacado de Youtube de un video de PHP llamado 8DEV 
foreach ($articulos as $a) 
{
    $nombre = strtolower($a["nombre"]);
    $imagen = '';
    // Imagenes de los objetos de la BD
    if (strpos($nombre, 'ordenador') !== false) 
    {
        $imagen = "https://juguettos.com/3443638-thickbox_default/A0175077.jpg";
    } 
    elseif (strpos($nombre, 'raqueta') !== false) 
    {
        $imagen = "https://i.pinimg.com/736x/c8/21/8d/c8218d202a86a04564682f3505498615.jpg";
    }
    elseif (strpos($nombre, 'balon') !== false) 
    {
        $imagen = "https://img.freepik.com/vector-gratis/fondo-balon-futbol-estilo-plano_23-2147789481.jpg?semt=ais_hybrid&w=740";
    }


    echo "<div class='articulo' draggable='true' data-codigo='" . $a["codigo"] . "'>";
    echo "<a href='eliminar_articulo.php?codigo=" . $a["codigo"] . "' class='delete' title='Eliminar'>🗑️</a>";
    if ($imagen) 
    {
        echo "<img src='$imagen' alt='" . $a["nombre"] . "' style='width:60px;height:auto;display:block;margin:auto;'>";
    }
    echo "<span class='nombre'>" . $a["nombre"] . "</span>";
    echo "<span class='precio'>" . $a["precio"] . " €</span>";
    echo "</div>";
}

?>
</div>

<hr class="clear"/>

<div id="contenedor_carrito">
    <div id="titulo_carrito">
        <span>Carrito</span>
    </div>

    <div id="barra_carrito">
        <div class="fondo" id="articulos_carrito">
        <?php
        
        //HAcemos un bucle para guardar los objetos en la sesion
        if (isset($_SESSION["carrito"])) 
        {
            foreach ($_SESSION["carrito"] as $codigo => $cantidad) 
            {
                //Con una consulta, se obtiene el nombre y precio de los objetos que hay en el carrito
                $sql = "SELECT nombre, precio FROM articulos WHERE codigo=$codigo";
                $resultados = mysqli_query($conexion, $sql);

                if ($fila = mysqli_fetch_assoc($resultados)) 
                {
                    $nombre = $fila["nombre"];
                    $precio = $fila["precio"];

                    //HAcemos que si queremos añadir 3 objetos al carrito, se añadan 3 divs con el mismo objeto y que se puede aliminar 1 por 1
                    //Tambien esta sacado de un video de Youtube de PHP, canal llamado 8DEV
                    for ($i = 0; $i < $cantidad; $i++) 
                    {
                        echo "<div class='articulo' draggable='true'>";
                        echo "<a href='?borrar_del_carrito=$codigo' class='delete' title='Quitar del carrito'>🗑️</a>";
                        echo "<span class='nombre'>$nombre</span>";
                        echo "<span class='precio'>$precio €</span>";
                        echo "</div>";
                    }
                }
            }
        }
        ?>
        </div>
    </div>

    <!----------------------------HTML DE LA PRACTICA ANTEIOR------------------------------------------------------->
    <div id="totales">
    <span class="sptexto">
        <label>Artículos </label><label class="cuenta" id="Numero_articulos">0</label>
    </span>
    <span class="sptexto">
        <label>Precio </label><label class="cuenta" id="Precio_total">0 €</label>
    </span>
</div>

</div>

<hr class="clear"/>
<div id="formularios">
    <div class="form">
        <p>Nuevo artículo</p>
        <form action="añadir.php" method="post">
            <fieldset>
                <label>Nombre</label>
                <input type="text" name="nombre">
                <label>Precio</label>
                <input type="text" name="precio">
                <input type="submit" value="Añadir" class="boton">
            </fieldset>
        </form>
    </div>
    <div class="form">
        <p>Nueva compra</p>
        <form method="post" action="carrito.php">
            <fieldset>
                <label>Artículo</label>
                <input type="text" name="articulo">
                <label>Cantidad</label>
                <input type="text" name="cantidad">
                <input type="submit" name="comprar" value="Comprar" class="boton">
            </fieldset>
        </form>
    </div>
</div>
<hr class="clear"/>

<div id="errores"></div>
<div style="display: flex; justify-content: center;">
    <div class="form">
        <p>Importar / Exportar CSV</p>
        <form method="post" action="importar.php" enctype="multipart/form-data">
            <fieldset>
                <label>Importar desde CSV</label>
                <input type="file" name="archivo_csv" required>
                <input type="submit" value="Importar" class="boton">
            </fieldset>
        </form>
        <form method="post" action="exportar.php">
            <fieldset>
                <label>Exportar a CSV</label>
                <input type="submit" value="Exportar" class="boton">
            </fieldset>
        </form>
    </div>
</div>

</body>
</html>
