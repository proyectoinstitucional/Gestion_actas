<?php
require_once __DIR__ . '/../../config/config.php';


if (!isset($_GET['ide'])) {
    echo "<p class='error'>No se especificó el acta a anular.</p>";
    exit;
}

$id_acta = (int) $_GET['ide'];

// Obtener los datos del acta
$query = "
    SELECT a.id_acta, a.tomo, a.folio, a.fecha, a.anulada, m.nombre AS materia
    FROM acta a
    JOIN materia m ON a.materia_id = m.id_materia
    WHERE a.id_acta = $id_acta AND a.tipo = 'Examen'
";
$result = $conn->query($query);

if (!$result || $result->num_rows === 0) {
    echo "<p class='error'>❌ No se encontró el acta solicitada.</p>";
    exit;
}

$acta = $result->fetch_assoc();

// Si ya está anulada
if ($acta['anulada']) {
    echo "<div class='container'>
            <h2>⚠️ Esta acta ya fue anulada previamente.</h2>
            <a href='actas_examen.php' class='btn-volver'>⬅ Volver</a>
          </div>";
    exit;
}
?>

<link rel="stylesheet" href="../css/examen.css">

<div class="container">
    <h2>❌ Anular Acta de Examen</h2>

    <div class="acta-info">
        <p><strong>📘 Materia:</strong> <?= htmlspecialchars($acta['materia']) ?></p>
        <p><strong>🧾 Tomo:</strong> <?= htmlspecialchars($acta['tomo']) ?></p>
        <p><strong>📄 Folio:</strong> <?= htmlspecialchars($acta['folio']) ?></p>
        <p><strong>📅 Fecha:</strong> <?= htmlspecialchars($acta['fecha']) ?></p>
    </div>

    <form method="post">
        <p class="advertencia">
            ⚠️ ¿Estás seguro que deseas anular esta acta?  
            Esta acción es <strong>irreversible</strong> y no podrá deshacerse.
        </p>

        <button type="submit" name="confirmar" class="btn-anular-grande">Anular Acta</button>
        <a href="actas_examen.php" class="btn-volver">Cancelar</a>
    </form>
</div>

<?php
// Si el usuario confirma la anulación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    $update = "UPDATE acta SET anulada = 1 WHERE id_acta = $id_acta";
    if ($conn->query($update)) {
        echo "<script>
                alert('✅ Acta anulada correctamente.');
                window.location.href = 'actas_examen.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Error al anular el acta.');
                window.location.href = 'actas_examen.php';
              </script>";
    }
}
?>


