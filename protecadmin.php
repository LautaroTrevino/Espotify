<?php
if ($_SESSION["rol"] != ADMIN_ROL_ID) {
    header("location:ingreso.php?op=NOADMIN");
    exit();
}
?>