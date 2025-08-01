<table align="center" border="1" width="90%">
    <tr>
        <td>Usuario: <?php echo ucfirst($_SESSION["usuario"]) ?></td>
        <td align="right">
            <?php if ($_SESSION["rol"] == ADMIN_ROL_ID) { ?>
                <a href="admin.php">Administrar</a>
            <?php } ?>
            <a href="salir.php">Salir</a>

        </td>
    </tr>
</table>