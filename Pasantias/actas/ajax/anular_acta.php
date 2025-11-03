<?php
require_once __DIR__ . '/../../config/config.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';




if (!isset($_GET['id'])) {
    header("Location: vistas/actas_examen.php?error=ID no especificado");
    exit;
}


$id_acta = intval($_GET['id']);
$conn->query("UPDATE acta SET anulada = 1 WHERE id_acta = $id_acta");

header("Location: vistas/actas_examen.php?success=Acta anulada correctamente");


exit;
?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
