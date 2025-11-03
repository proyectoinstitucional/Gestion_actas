<?php
require_once __DIR__ . '/../../config/config.php';
include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/navbar.php';
?>

<link rel="stylesheet" href="../css/examen.css">

<div class="contenedor-volver">
    <a href="../indexactas.php" class="btn-volver">⬅ Volver</a>
</div>

<h2 class="titulo-pagina">📘 Actas de Exámenes</h2>

<!-- 🔍 Buscador -->
<div class="buscador">
    <form method="get" class="form-busqueda">
        <input type="number" name="tomo" placeholder="Buscar por Tomo" value="<?= htmlspecialchars($_GET['tomo'] ?? '') ?>">
        <input type="number" name="folio" placeholder="Buscar por Folio" value="<?= htmlspecialchars($_GET['folio'] ?? '') ?>">
        <button type="submit" class="btn-buscar">Buscar</button>
        <a href="actas_examen.php" class="btn-reset">Limpiar</a>
    </form>
</div>

<?php
// ==========================
// 🧮 Validación de entradas
// ==========================
$errores = [];
$where = "WHERE tipo = 'Examen'";
$params = [];

if (!empty($_GET['tomo'])) {
    $tomo = $_GET['tomo'];
    if (!ctype_digit($tomo) || $tomo < 1 || $tomo > 200) {
        $errores[] = "El número de tomo debe estar entre 1 y 200.";
    } else {
        $where .= " AND tomo = ?";
        $params[] = (int)$tomo;
    }
}

if (!empty($_GET['folio'])) {
    $folio = $_GET['folio'];
    if (!ctype_digit($folio) || $folio < 1 || $folio > 200) {
        $errores[] = "El número de folio debe estar entre 1 y 200.";
    } else {
        $where .= " AND folio = ?";
        $params[] = (int)$folio;
    }
}

if ($errores) {
    echo "<div class='errores'>";
    foreach ($errores as $e) {
        echo "<p style='color:red;'>⚠️ $e</p>";
    }
    echo "</div>";
}

// ==========================
// 📋 Consulta SQL
// ==========================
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

// ==========================
// 📊 Mostrar resultados
// ==========================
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
                    <a href='detalleacta_examen.php?id={$row['id_acta']}' class='btn-ver'>👁 Ver</a>
                    <a href='anular_actaexamen.php?ide={$row['id_acta']}' class='btn-anular' onclick='return confirmarAnulacion()'>❌ Anular</a>
                </td>
              </tr>";
    }
    echo "</tbody></table>";
} else {
    echo "<p class='sin-actas'>No se encontraron actas de examen registradas.</p>";
}
?>

<script>
function confirmarAnulacion() {
    return confirm("⚠️ ¿Seguro que deseas ANULAR esta acta? Esta acción es IRREVERSIBLE.");
}
</script>
