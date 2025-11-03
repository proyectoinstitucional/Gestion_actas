<?php
require_once __DIR__ . '/../config/config.php';

// ─────────────────────────────────────────────
// CARGAR TODAS LAS MATERIAS DISPONIBLES
// ─────────────────────────────────────────────
$query_todas_materias = "SELECT id_materia, nombre FROM materia ORDER BY nombre ASC";
$result_todas_materias = mysqli_query($conn, $query_todas_materias);
if (!$result_todas_materias) {
    die("Error al consultar materias: " . mysqli_error($conn));
}

$materias_asignadas = [];

// ─────────────────────────────────────────────
// PROCESAR FORMULARIO DE NUEVO PROFESOR
// ─────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = mysqli_real_escape_string($conn, trim($_POST['nombre']));
    $apellido = mysqli_real_escape_string($conn, trim($_POST['apellido']));
    $dni = mysqli_real_escape_string($conn, trim($_POST['dni_profesor']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $estado = mysqli_real_escape_string($conn, trim($_POST['estado']));
    $materias = isset($_POST['materias']) ? $_POST['materias'] : [];

    $query_insert_profesor = "
        INSERT INTO profesor (nombre, apellido, dni_profesor, email, estado)
        VALUES ('$nombre', '$apellido', '$dni', '$email', '$estado')
    ";

    $ok1 = mysqli_query($conn, $query_insert_profesor);
    if (!$ok1) {
        die("Error al insertar profesor: " . mysqli_error($conn));
    }

    $id_profesor = mysqli_insert_id($conn);

    $ok2 = true;
    foreach ($materias as $id_materia) {
        $id_materia = intval($id_materia);
        $ok2 = $ok2 && mysqli_query(
            $conn,
            "INSERT INTO profesormateria (profesor_id, materia_id) VALUES ($id_profesor, $id_materia)"
        );
    }

    if ($ok1 && $ok2) {
        echo "<script>alert('Profesor agregado correctamente.'); window.location.href='indexprofesores.php';</script>";
        exit;
    } else {
        echo "<p class='mensaje-error'>Error al agregar profesor: " . mysqli_error($conn) . "</p>";
    }
}

mysqli_close($conn);
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>
<link rel="stylesheet" href="css/agregarprofesor.css">

<div class="contenedor-agregarprofesor">
    <h2 class="titulo-agregarprofesor">➕ Añadir Profesor</h2>

    <form method="POST" class="formulario-agregarprofesor">

        <div class="grupo-campos">
            <div class="campo">
                <label>Nombre:</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="campo">
                <label>Apellido:</label>
                <input type="text" name="apellido" required>
            </div>
        </div>

        <div class="grupo-campos">
            <div class="campo">
                <label>DNI:</label>
                <input type="text" name="dni_profesor">
            </div>
            <div class="campo">
                <label>Email:</label>
                <input type="email" name="email">
            </div>
            <div class="campo">
                <label>Estado:</label>
                <select name="estado">
                    <option value="ACTIVO" selected>Activo</option>
                    <option value="INACTIVO">Inactivo</option>
                </select>
            </div>
        </div>

        <hr>

        <div class="bloque-materias">
            <label>Materias a cargo:</label>
            <div class="lista-materias">
                <?php while ($materia = mysqli_fetch_assoc($result_todas_materias)): ?>
                    <div class="materia-item">
                        <label>
                            <input type="checkbox" 
                                   name="materias[]" 
                                   value="<?= $materia['id_materia'] ?>"
                                   <?= in_array($materia['id_materia'], $materias_asignadas) ? 'checked' : '' ?>>
                            <?= htmlspecialchars($materia['nombre']) ?>
                        </label>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="botones-form">
            <button type="submit" class="btn-guardar">💾 Guardar Profesor</button>
            <a href="indexprofesores.php" class="btn-volver">↩ Volver</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '../../includes/footer.php'; ?>
