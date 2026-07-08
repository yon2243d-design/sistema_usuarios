<?php
session_start();
include "conexion.php";

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

$id = $_GET["id"];

$sql = "SELECT * FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];

    $sql = "UPDATE usuarios SET nombre = ?, correo = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $nombre, $correo, $id);
    $stmt->execute();

    header("Location: usuarios.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contenedor">
    <h2>Editar Usuario</h2>

    <form method="POST">
        <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>" required>
        <input type="email" name="correo" value="<?php echo $usuario['correo']; ?>" required>
        <button type="submit">Guardar Cambios</button>
    </form>

    <a href="usuarios.php" class="btn">Cancelar</a>
</div>

</body>
</html>