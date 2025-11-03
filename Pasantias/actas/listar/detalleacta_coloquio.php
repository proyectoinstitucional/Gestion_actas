<?php
require_once __DIR__ . '/../../config/config.php';
include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/navbar.php';

// ===========================
// ✅ Validación de ID
// ===========================
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>Error: ID de acta no válido.</p>";
    exit;
}

$id_acta = intval($_GET['id']);

// ===========================
// 📋 Obtener datos del acta
// ===========================
$sql_acta = "
    SELECT a.*, m.nombre AS materia
    FROM acta a
    JOIN materia m ON a.materia_id = m.id_materia
    WHERE a.id_acta = ? AND a.tipo = 'Coloquio'
";
$stmt = $conn->prepare($sql_acta);
$stmt->bind_param("i", $id_acta);
$stmt->execute();
$acta = $stmt->get_result()->fetch_assoc();

if (!$acta) {
    echo "<p>Acta de Coloquio no encontrada.</p>";
    exit;
}
?>

<link rel="stylesheet" href="../css/coloquio.css">

<div class="contenedor-volver">
    <a href="actas_coloquio.php" class="btn-volver">⬅ Volver a Coloquios</a>
</div>

<h2>📄 Acta de Coloquio - Tomo <?= $acta['tomo'] ?> | Folio <?= $acta['folio'] ?></h2>

<?php if ($acta['anulada']): ?>
    <p style="color:red; font-weight:bold;">⚠️ ESTA ACTA ESTÁ ANULADA</p>
<?php endif; ?>

<p><strong>Fecha:</strong> <?= $acta['fecha'] ?> |
   <strong>Materia:</strong> <?= $acta['materia'] ?></p>
<p><strong>Curso:</strong> <?= $acta['curso'] ?> |
   <strong>División:</strong> <?= $acta['division'] ?> |
   <strong>Turno:</strong> <?= $acta['turno'] ?> |
   <strong>Ciclo:</strong> <?= $acta['ciclo'] ?></p>

<?php
// ===========================
// 👨‍🏫 Profesores
// ===========================
$sql_prof = "
    SELECT p.apellido, p.nombre 
    FROM actaprofesor ap
    JOIN profesor p ON ap.profesor_id = p.id_profesor
    WHERE ap.id_acta = ?
";
$stmt = $conn->prepare($sql_prof);
$stmt->bind_param("i", $id_acta);
$stmt->execute();
$profesores = $stmt->get_result();

if ($profesores->num_rows > 0) {
    echo "<h3>👨‍🏫 Profesores</h3><ul>";
    while ($p = $profesores->fetch_assoc()) {
        echo "<li>{$p['apellido']}, {$p['nombre']}</li>";
    }
    echo "</ul>";
}

// ===========================
// 👨‍🎓 Alumnos
// ===========================
$sql_alumnos = "
    SELECT a.dni, a.apellido, a.nombre, pa.nota_escrita_num, pa.nota_oral_num, pa.nota_final_num, pa.condicion
    FROM participacion pa
    JOIN alumno a ON pa.dni = a.dni
    WHERE pa.id_acta = ?
";
$stmt = $conn->prepare($sql_alumnos);
$stmt->bind_param("i", $id_acta);
$stmt->execute();
$alumnos = $stmt->get_result();

if ($alumnos->num_rows > 0) {
    echo "<h3>👨‍🎓 Alumnos</h3>
          <table class='tabla-alumnos'>
          <tr><th>DNI</th><th>Apellido</th><th>Nombre</th><th>Escrita</th><th>Oral</th><th>Final</th><th>Condición</th></tr>";
    while ($a = $alumnos->fetch_assoc()) {
        echo "<tr>
                <td>{$a['dni']}</td>
                <td>{$a['apellido']}</td>
                <td>{$a['nombre']}</td>
                <td>{$a['nota_escrita_num']}</td>
                <td>{$a['nota_oral_num']}</td>
                <td>{$a['nota_final_num']}</td>
                <td>{$a['condicion']}</td>
              </tr>";
    }
    echo "</table>";
}

// ===========================
// 📊 Resumen
// ===========================
$sql_resumen = "SELECT * FROM resumenacta WHERE id_acta = ?";
$stmt = $conn->prepare($sql_resumen);
$stmt->bind_param("i", $id_acta);
$stmt->execute();
$resumen = $stmt->get_result()->fetch_assoc();

if ($resumen) {
    echo "<h3>📊 Resumen</h3>
          <p><strong>Presentes:</strong> {$resumen['presentes_num']} |
             <strong>Ausentes:</strong> {$resumen['ausentes_num']} |
             <strong>Aprobados:</strong> {$resumen['aprobados_num']} |
             <strong>Desaprobados:</strong> {$resumen['desaprobados_num']}</p>";
}
?>
