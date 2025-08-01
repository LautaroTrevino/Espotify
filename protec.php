<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("location:ingreso.php?op=PROHIBIDO");
    exit();
}
?>