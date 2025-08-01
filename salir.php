<?php
include("protec.php");
include "parametros.php";

session_destroy();
header("location:ingreso.php?op=SALIR");
?>