<?php
include("protec.php");
include "parametros.php";
include("protecadmin.php");
include "conexion.php";

$sql = "SELECT * FROM artistas ORDER BY nombre";
$artistas = mysqli_query($link, $sql);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo TITULO; ?></title>
</head>

<body>
    <?php include "barra.php" ?>
    <h1><?php echo TITULO; ?></h1>

    <hr>
    <h3>Artistas en Catálogo</h3>
    <br>
    <?php if (@mysqli_num_rows($artistas)) { ?>
        <table border="1" width="80%" align="center" cellspacing="0" cellpadding="5">
            <?php while ($fila = mysqli_fetch_array($artistas)) { ?>
                <tr>
                    <td width="100">
                        <?php
                        $id = $fila["artista_id"];
                        if (file_exists("img/artistas/$id.png")) { ?>
                            <img src="img/artistas/<?= $id ?>.png" width="100" height="120">
                        <?php } else { ?>
                            <img src="img/artistas/artista.png" alt="No existe" width="100" height="120">
                        <?php } ?>
                    </td>
                    <td>
                        <h3><?php echo $fila["nombre"] ?></h3>
                        <p><?php echo $fila["nacionalidad"] ?></p>
                        <p><a href="discos.php?artista_id=<?= $id ?>">Discografía</a></p>
                    </td>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <h3>No hay artistas!</h3>
    <?php } ?>
</body>

</html>