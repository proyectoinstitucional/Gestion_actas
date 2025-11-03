<?php

require_once __DIR__ . '/../../config/config.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';



if (!isset($_GET['idc'])) {
    header("Location: vistas/actas_coloquio.php?error=ID no especificado");
    exit;
}


$id_actac = intval($_GET['idc']);
$conn->query("UPDATE acta SET anulada = 1 WHERE id_acta = $id_actac");

header("Location: vistas/actas_coloquio.php?success=Acta anulada correctamente");


exit;
?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
