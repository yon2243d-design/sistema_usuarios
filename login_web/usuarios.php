<?php
session_start();
include "conexion.php";

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT id, nombre, correo, fecha_registro FROM usuarios";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios Registrados</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contenedor tabla">
    <h2>Listado de Usuarios</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Fecha de Registro</th>
            <th>Acciones</th>
        </tr>

        <?php while ($fila = $resultado->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $fila["id"]; ?></td>
            <td><?php echo $fila["nombre"]; ?></td>
            <td><?php echo $fila["correo"]; ?></td>
            <td><?php echo $fila["fecha_registro"]; ?></td>
            <td>
                <a href="editar_usuario.php?id=<?php echo $fila['id']; ?>" class="btn">
                    Editar
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>

    <br>

    <a href="dashboard.php" class="btn">Regresar</a>

</div>

</body>
</html>