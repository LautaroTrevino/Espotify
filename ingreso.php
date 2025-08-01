<?php
include "parametros.php";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo TITULO; ?></title>
</head>

<body>
    <h1 align="center"><?php echo TITULO; ?></h1>

    <?php
    if (isset($_GET["op"])) {
        switch ($_GET["op"]) {
            case 'INCORRECTO':
                echo "<p align='center'><b> Usuario incorrecto</b></p>";
                break;
            case 'PROHIBIDO':
                echo "<p align='center'><b> Primero tenes que logearte</b></p>";
                break;
            case 'SALIR':
                echo "<p align='center'><b> Sesión cerrada</b></p>";
                break;


        }
    }
    ?>
    <form action="login.php" method="post">
        <table width="300" cellpadding="5" cellspacing="0" align="center">
            <tr>
                <td><label for="usuario">Usuario:</label></td>
                <td>
                    <input type="text" name="usuario" id="usuario">
                </td>
            </tr>
            <tr>
                <td>
                    <label for="password">Contraseña:</label>
                </td>
                <td>
                    <input type="password" name="password" id="password">
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <input type="submit" value="Ingresar">
                </td>
                <td>
                    <button><a href="registrarse.php">Registrarse</a></button>
                </td>
            </tr>
        </table>
    </form>
</body>

</html>