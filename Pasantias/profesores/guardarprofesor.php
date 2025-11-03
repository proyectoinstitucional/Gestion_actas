<?php
require_once __DIR__ . '/../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_profesor = mysqli_real_escape_string($conn, $_POST['id_profesor']);
    $apellido = mysqli_real_escape_string($conn, $_POST['apellido']);
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $estado = strtolower(trim(mysqli_real_escape_string($conn, $_POST['estado'])));

    // Validamos el estado
    if ($estado !== 'activo' && $estado !== 'inactivo') {
        die("Estado inválido.");
    }

    // Actualizamos correctamente el profesor
    $query = "UPDATE profesor 
              SET apellido='$apellido', nombre='$nombre', email='$email', estado='$estado' 
              WHERE id_profesor='$id_profesor'";

    if (mysqli_query($conn, $query)) {
        // Redirigimos al index
        header("Location: indexprofesores.php?msg=ok");
        exit;
    } else {
        die("Error al actualizar: " . mysqli_error($conn));
    }
}

mysqli_close($conn);
