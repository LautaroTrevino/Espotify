<?php
include("protec.php");
include "parametros.php";
include "conexion.php";

if (isset($_GET["disco_id"])) {
    $disco_id=intval($_GET["disco_id"]);

    $sql="SELECT * FROM discos WHERE disco_id=$disco_id";
    $res=mysqli_query($link,$sql);
    if (@mysqli_num_rows($res)) {
        $disco=mysqli_fetch_array($res);
        /* print_r($disco); */
    }else{
        header("location:index.php");
        exit();
    }
    $sql="SELECT * FROM temas WHERE disco_id=$disco_id ORDER BY titulo";
} else {
    $sql="SELECT * FROM temas ORDER BY titulo";
}


$discos=mysqli_query($link,$sql);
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
    <h3>Temas del Disco / <a href="discos.php?artista_id=<?php echo $disco["artista_id"]?>">Ir a Artistas</a></h3>
    <h1 align="center"><?php echo $disco["titulo"]?></h1>
    <br>
    <?php if(@mysqli_num_rows($discos)){ ?>
        <table border="1" width="80%" align="center" cellspacing="0" cellpadding="5">
            <?php while($fila=mysqli_fetch_array($discos)){ ?>
                <tr>
                    <td width="100">
                        <?php 
                        $id=$fila["disco_id"];
                        if(file_exists("img/discos/$id.png")){ ?>
                            <img src="img/discos/<?=$id?>.png" width="100" height="100">
                        <?php }else{ ?>
                            <img src="img/discos/disco.png" alt="No existe" width="100" height="100">
                        <?php } ?>
                    </td>
                    <td>
                        <h3><?php echo $fila["titulo"]?></h3>
                        <p>Duracion: <?php echo $fila["duracion"]?></p>
                    </td>
                </tr>
            <?php } ?>
        </table>
    <?php }else{ ?>
        <h3>No hay Temas!</h3>
    <?php } ?>
</body>
</html>