<?php
require_once __DIR__ . '/../../config/config.php';


$id_acta = isset($_GET['idc']) ? (int)$_GET['idc'] : 0;

if ($id_acta <= 0) {
    echo "<p class='error'>❌ ID de acta inválido.</p>";
    echo "<a href='actas_coloquio.php' class='btn-volver'>⬅ Volver</a>";
    // include __DIR__ . '/../../includes/footer.php';
    exit;
}

// Verificar si el acta existe
$sql = "SELECT id_acta, tomo, folio, anulada FROM acta WHERE id_acta = ? AND tipo = 'Coloquio'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_acta);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p class='error'>❌ No se encontró el acta seleccionada.</p>";
    echo "<a href='actas_coloquio.php' class='btn-volver'>⬅ Volver</a>";
    include __DIR__ . '/../../includes/footer.php';
    exit;
}

$acta = $result->fetch_assoc();

// Si ya está anulada, mostrar aviso
if ($acta['anulada']) {
    echo "<div class='contenedor'>
            <h2>⚠️ Esta acta ya se encuentra ANULADA.</h2>
            <a href='actas_coloquio.php' class='btn-volver'>⬅ Volver</a>
          </div>";
    // include __DIR__ . '/../../includes/footer.php';
    exit;
}

// Si se confirmó la anulación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    try {
        $update = $conn->prepare("UPDATE acta SET anulada = 1 WHERE id_acta = ?");
        $update->bind_param("i", $id_acta);
        $update->execute();

        echo "<div class='contenedor'>
                <h2 class='exito'>✅ El acta del Tomo {$acta['tomo']} Folio {$acta['folio']} ha sido ANULADA correctamente.</h2>
                <a href='actas_coloquio.php' class='btn-volver'>⬅ Volver a Actas de Coloquio</a>
              </div>";
    } catch (Throwable $e) {
        echo "<div class='contenedor'>
                <h2 class='error'>❌ Error al anular el acta: {$e->getMessage()}</h2>
                <a href='actas_coloquio.php' class='btn-volver'>⬅ Volver</a>
              </div>";
    }

    // include __DIR__ . '/../../includes/footer.php';
    exit;
}
?>

<link rel="stylesheet" href="/css/coloquio.css">

<div class="contenedor">
    <h2>❌ Anular Acta de Coloquio</h2>

    <p>Estás a punto de anular el acta:</p>
    <ul class="detalle-acta">
        <li><strong>ID:</strong> <?= htmlspecialchars($acta['id_acta']) ?></li>
        <li><strong>Tomo:</strong> <?= htmlspecialchars($acta['tomo']) ?></li>
        <li><strong>Folio:</strong> <?= htmlspecialchars($acta['folio']) ?></li>
    </ul>

    <p class="alerta">⚠️ Esta acción es <strong>IRREVERSIBLE</strong>. Una vez anulada, el acta quedará marcada como “ANULADA” y no podrá editarse ni reactivarse.</p>

    <form method="post" class="form-anular" onsubmit="return confirmarAnulacion();">
        <button type="submit" name="confirmar" class="btn-anular">❌ Confirmar Anulación</button>
        <a href="actas_coloquio.php" class="btn-volver">⬅ Cancelar</a>
    </form>
</div>

<script>
function confirmarAnulacion() {
    return confirm("⚠️ ¿Seguro que deseas ANULAR esta acta? Esta acción no se puede deshacer.");
}
</script>


