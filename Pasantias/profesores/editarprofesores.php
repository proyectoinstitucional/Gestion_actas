<?php
require_once  __DIR__ . '/../config/config.php';

// Obtener ID del profesor
$id_profesor = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id_profesor <= 0) {
    die("ID de profesor inválido.");
}

// ─────────────────────────────────────────────
// CARGAR DATOS DEL PROFESOR
// ─────────────────────────────────────────────
$query_profesor = "SELECT * FROM profesor WHERE id_profesor = $id_profesor";
$result_profesor = mysqli_query($conn, $query_profesor);
if (!$result_profesor) {
    die("Error al consultar profesor: " . mysqli_error($conn));
}
$profesor = mysqli_fetch_assoc($result_profesor);
if (!$profesor) {
    die("Profesor no encontrado.");
}

// ─────────────────────────────────────────────
// CARGAR MATERIAS
// ─────────────────────────────────────────────
$query_todas_materias = "SELECT id_materia, nombre FROM materia ORDER BY nombre ASC";
$result_todas_materias = mysqli_query($conn, $query_todas_materias);
if (!$result_todas_materias) {
    die("Error al consultar materias: " . mysqli_error($conn));
}

// ─────────────────────────────────────────────
// CARGAR MATERIAS ASIGNADAS
// ─────────────────────────────────────────────
$query_materias_asignadas = "SELECT materia_id FROM profesormateria WHERE profesor_id = $id_profesor";
$result_materias_asignadas = mysqli_query($conn, $query_materias_asignadas);
$materias_asignadas = [];
if ($result_materias_asignadas) {
    while ($row = mysqli_fetch_assoc($result_materias_asignadas)) {
        $materias_asignadas[] = $row['materia_id'];
    }
}

// ─────────────────────────────────────────────
// ACTUALIZAR DATOS DEL PROFESOR
// ─────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = mysqli_real_escape_string($conn, trim($_POST['nombre']));
    $apellido = mysqli_real_escape_string($conn, trim($_POST['apellido']));
    $dni = mysqli_real_escape_string($conn, trim($_POST['dni_profesor']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $estado = mysqli_real_escape_string($conn, trim($_POST['estado']));
    $materias = isset($_POST['materias']) ? $_POST['materias'] : [];

    $update_profesor = "
        UPDATE profesor 
        SET nombre = '$nombre', apellido = '$apellido', dni_profesor = '$dni', 
            email = '$email', estado = '$estado'
        WHERE id_profesor = $id_profesor
    ";
    $ok1 = mysqli_query($conn, $update_profesor);

    mysqli_query($conn, "DELETE FROM profesormateria WHERE profesor_id = $id_profesor");
    $ok2 = true;
    foreach ($materias as $id_materia) {
        $id_materia = intval($id_materia);
        $ok2 = $ok2 && mysqli_query(
            $conn,
            "INSERT INTO profesormateria (profesor_id, materia_id) VALUES ($id_profesor, $id_materia)"
        );
    }

    if ($ok1 && $ok2) {
        echo "<script>alert('Profesor actualizado correctamente.'); window.location.href='indexprofesores.php';</script>";
        exit;
    } else {
        echo "<p class='mensaje-error'>Error al actualizar: " . mysqli_error($conn) . "</p>";
    }
}
mysqli_close($conn);
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<link rel="stylesheet" href="css/editarprofesor.css">

<div class="editarprofesor-container">
    <h2 class="editarprofesor-titulo">Editar Profesor</h2>

    <form method="POST" class="editarprofesor-form">

        <div class="form-grupo">
            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($profesor['nombre']) ?>" required>
        </div>

        <div class="form-grupo">
            <label>Apellido:</label>
            <input type="text" name="apellido" value="<?= htmlspecialchars($profesor['apellido']) ?>" required>
        </div>

        <div class="form-grupo">
            <label>DNI:</label>
            <input type="text" name="dni_profesor" value="<?= htmlspecialchars($profesor['dni_profesor']) ?>">
        </div>

        <div class="form-grupo">
            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($profesor['email']) ?>">
        </div>

        <div class="form-grupo">
            <label>Estado:</label>
            <select name="estado">
                <option value="ACTIVO" <?= $profesor['estado'] === 'ACTIVO' ? 'selected' : '' ?>>Activo</option>
                <option value="INACTIVO" <?= $profesor['estado'] === 'INACTIVO' ? 'selected' : '' ?>>Inactivo</option>
            </select>
        </div>

        <hr class="form-separador">

        <div class="materias-seccion">
            <label class="materias-label">Materias a cargo:</label>
            <div class="materias-grid">
                <?php while ($materia = mysqli_fetch_assoc($result_todas_materias)): ?>
                    <label class="materia-check">
                        <input type="checkbox" name="materias[]" 
                            value="<?= $materia['id_materia'] ?>"
                            <?= in_array($materia['id_materia'], $materias_asignadas) ? 'checked' : '' ?>>
                        <span><?= htmlspecialchars($materia['nombre']) ?></span>
                    </label>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="botones-form">
            <button type="submit" class="btn-guardar">💾 Guardar Cambios</button>
            <a href="indexprofesores.php" class="btn-volver">↩️ Volver</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '../../includes/footer.php'; ?>
