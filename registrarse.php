<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de Usuario</title>
</head>
<body>
  <h2 align="center">Registro de Usuario</h2>
  <form action="registro.php" method="post" align="center">
    <label for="usuario">Nombre de usuario:</label><br>
    <input type="text" id="usuario" name="usuario" required><br><br>

    <label for="password">Contraseña:</label><br>
    <input type="password" id="password" name="password" required><br><br>

    <button type="submit">Registrar</button>
    <button><a href="login.php">Volver</a></button>
  </form>
</body>
</html>
