<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contenedor">
    <h1>Bienvenido, <?php echo $_SESSION["usuario"]; ?></h1>
    <p>Has iniciado sesión correctamente.</p>

    <a href="usuarios.php" class="btn">Ver usuarios registrados</a>
    <a href="logout.php" class="btn rojo">Cerrar sesión</a>
</div>

</body>
</html>