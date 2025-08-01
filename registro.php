<?php
// registro.php

// 1. Arrancamos sesión si luego quisieras usar $_SESSION (opcional)
// session_start();

// 2. Incluimos constantes y conexión
include 'parametros.php';  // define HOST, USUARIO, PASSWORD, DB…
include 'conexion.php';    // crea $link

// 3. Solo aceptamos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Acceso no autorizado.');
}

// 4. Recoger y sanear datos
$usuario = trim(strtolower($_POST['usuario'] ?? ''));
$password = $_POST['password'] ?? '';

// 5. Validaciones básicas
if (empty($usuario) || empty($password)) {
    exit("<p align='center'><b>Todos los campos son obligatorios.</b></p>");
}


// 6. Verificar que no exista ya el usuario
$stmt = mysqli_prepare($link, "SELECT usuario_id FROM usuarios WHERE usuario = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $usuario);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    mysqli_stmt_close($stmt);
    exit('El nombre de usuario ya está en uso.');
}
mysqli_stmt_close($stmt);

// 7. Generar hash con MD5
$passHash = md5($password);

// 8. Insertar nuevo usuario
$stmt = mysqli_prepare(
    $link,
    "INSERT INTO usuarios (usuario, password, estado) VALUES (?, ?, 1)"
);
mysqli_stmt_bind_param($stmt, 'ss', $usuario, $passHash);

if (mysqli_stmt_execute($stmt)) {
    $mensaje = "<p align='center'><b>Registro exitoso. ¡Bienvenido, "
        . htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8')
        . "!</b></p>";
} else {
    exit('Error al registrar usuario: ' . mysqli_error($link));
}

mysqli_stmt_close($stmt);
mysqli_close($link);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro</title>
</head>

<body>
    <h3><?php echo $mensaje; ?></h3>
    <button style="display: block; margin: 0 auto;">
        <a href="ingreso.php">Volver al inicio</a>
    </button>
</body>

</html>