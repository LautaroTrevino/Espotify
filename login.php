<?php
session_start();
include "parametros.php";
if(isset($_POST["usuario"]) and isset($_POST["password"])){
    $usuario=trim(strtolower($_POST["usuario"]));
    $password=$_POST["password"];
    if(strlen($usuario)>0){
        include "conexion.php";
        $pass=md5($password);
        $query= "SELECT * FROM usuarios WHERE usuario='$usuario' AND password='$pass' LIMIT 1";
        $res=mysqli_query($link,$query);
        if(@mysqli_num_rows($res)){
            $u=mysqli_fetch_array($res);
            if($u["estado"]==1){
                $_SESSION["usuario_id"]=$u["usuario_id"];
                $_SESSION["usuario"]=$usuario;
                $_SESSION["rol"]=$u["rol_id"];
                header("location:artistas.php");
            }else{
                header("location:ingreso.php?op=INACTIVO");    
            }
        }else{
            //Usuario incorrecto
            header("location:ingreso.php?op=INCORRECTO");    
        }
        exit();
    }
}
header("location:ingreso.php");