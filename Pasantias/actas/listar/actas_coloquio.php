<?php
require_once __DIR__ . '/../../config/config.php';
include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/navbar.php';
?>

<link rel="stylesheet" href="../css/coloquio.css">

<div class="contenedor-volver">
    <a href="../indexactas.php" class="btn-volver">⬅ Volver</a>
</div>

<h2 class="titulo-pagina">📗 Actas de Coloquio</h2>

<!-- 🔍 Buscador -->
<div class="buscador">
    <form method="get" class="form-busqueda">
        <input type="number" name="tomo" placeholder="Buscar por Tomo" value="<?= $_GET['tomo'] ?? '' ?>">
        <input type="number" name="folio" placeholder="Buscar por Folio" value="<?= $_GET['folio'] ?? '' ?>">
        <button type="submit" class="btn-buscar">Buscar</button>
        <a href="actas_coloquio.php" class="btn-reset">Limpiar</a>
    </form>
</div>

<?php
// ==========================
// 📋 CONSULTA DE ACTAS
// ==========================

$where = "WHERE tipo = 'Coloquio'";
$params = [];

if (!empty($_GET['tomo'])) {
    $where .= " AND tomo = ?";
    $params[] = $_GET['tomo'];
}

if (!empty($_GET['folio'])) {
    $where .= " AND folio = ?";
    $params[] = $_GET['folio'];
}

$sql = "
    SELECT a.id_acta, a.tomo, a.folio, a.fecha, m.nombre AS materia, a.anulada
    FROM acta a
    JOIN materia m ON a.materia_id = m.id_materia
    $where
    ORDER BY a.tomo ASC, a.folio ASC
";

$stmt = $conn->prepare($sql);
if ($params) {
    $types = str_repeat("i", count($params));
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $tomo_actual = null;
    while ($row = $result->fetch_assoc()) {
        if ($tomo_actual !== $row['tomo']) {
            if ($tomo_actual !== null) echo "</table>";
            $tomo_actual = $row['tomo'];
            echo "<h3 class='subtitulo-tomo'>📖 Tomo {$tomo_actual}</h3>";
            echo "<table class='tabla-actas'>
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Fecha</th>
                            <th>Materia</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>";
        }

        $estado = $row['anulada']
            ? "<span class='estado-anulada'>ANULADA</span>"
            : "<span class='estado-vigente'>VIGENTE</span>";

        echo "<tr>
                <td>{$row['folio']}</td>
                <td>{$row['fecha']}</td>
                <td>{$row['materia']}</td>
                <td>{$estado}</td>
                <td>
                    <a href='detalleacta_coloquio.php?id={$row['id_acta']}' class='btn-ver'>👁 Ver</a>
                    <a href='anular_actacoloquio.php?idc={$row['id_acta']}' class='btn-anular' onclick='return confirmarAnulacion()'>❌ Anular</a>
                </td>
              </tr>";
    }
    echo "</tbody></table>";
} else {
    echo "<p class='sin-actas'>No se encontraron actas de coloquio registradas.</p>";
}
?>

<script>
function confirmarAnulacion() {
    return confirm("⚠️ ¿Seguro que deseas ANULAR esta acta? Esta acción es IRREVERSIBLE.");
}
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
