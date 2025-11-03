<?php
require_once __DIR__ . '/../config/config.php';

if (isset($_POST['id'], $_POST['estado'])) {
    $id = (int) $_POST['id'];
    $estado = $_POST['estado'] === 'activo' ? 'inactivo' : 'activo';

    $query = "UPDATE profesor SET estado = '$estado' WHERE id_profesor = $id";
    mysqli_query($conn, $query);
}

mysqli_close($conn);
?>
