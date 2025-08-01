<?php
include("protec.php");
include "parametros.php";
include ("protecadmin.php");
include "conexion.php";


$sql="SELECT * FROM artistas ORDER BY nombre";
$artistas=mysqli_query($link,$sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo TITULO; ?></title>
</head>
<body>

<h1>hola</h1>
    
</body>
</html>