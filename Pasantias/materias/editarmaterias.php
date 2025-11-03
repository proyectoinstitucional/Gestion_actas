<?php
require_once __DIR__ . '/../config/config.php';
include __DIR__ . '/../includes/header.php';
echo '<link rel="stylesheet" href="css/materia.css?v=10">';
include __DIR__ . '/../includes/navbar.php';

if (!isset($_GET['id'])) {
    header("Location: indexmaterias.php");
    exit();
}

$id = intval($_GET['id']);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"]);
    $plan = trim($_POST["plan_estudios"]);
    $anio = (int)$_POST["anio_cursada"];
    $estado = $_POST["estado"]; // <-- agrega esto

    $sql = "UPDATE materia SET nombre=?, plan_estudios=?, anio_cursada=?, estado=? WHERE id_materia=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisi", $nombre, $plan, $anio, $estado, $id);
    $stmt->execute();

    header("Location: indexmaterias.php");
    exit();
}


$sql = "SELECT * FROM materia WHERE id_materia=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$materia = $result->fetch_assoc();
?>

<div class="materias-page container py-4">
    <h2 class="text-warning fw-bold mb-4">Editar Materia</h2>

    <form method="POST" class="form-materia">
    <label for="nombre">Nombre</label>
    <input type="text" name="nombre" id="nombre" value="<?php echo htmlspecialchars($materia['nombre']); ?>" required>

    <label for="plan_estudios">Plan de Estudios</label>
    <input type="text" name="plan_estudios" id="plan_estudios" value="<?php echo htmlspecialchars($materia['plan_estudios']); ?>" required>

    <label for="anio_cursada">Año de Cursada</label>
<select name="anio_cursada" id="anio_cursada" required>
    <option value="">Seleccione un año</option>
    <option value="1" <?= ($materia['anio_cursada'] == 1) ? 'selected' : '' ?>>1° Año</option>
    <option value="2" <?= ($materia['anio_cursada'] == 2) ? 'selected' : '' ?>>2° Año</option>
    <option value="3" <?= ($materia['anio_cursada'] == 3) ? 'selected' : '' ?>>3° Año</option>
    <option value="4" <?= ($materia['anio_cursada'] == 4) ? 'selected' : '' ?>>4° Año</option>
    <option value="5" <?= ($materia['anio_cursada'] == 5) ? 'selected' : '' ?>>5° Año</option>
    <option value="6" <?= ($materia['anio_cursada'] == 6) ? 'selected' : '' ?>>6° Año</option>
    <option value="7" <?= ($materia['anio_cursada'] == 7) ? 'selected' : '' ?>>7° Año</option>
</select>



    <label for="estado">Estado</label>
    <select name="estado" id="estado" required>
        <option value="1" <?php echo ($materia['estado'] == '1') ? 'selected' : ''; ?>>Activo</option>
        <option value="0" <?php echo ($materia['estado'] == '0') ? 'selected' : ''; ?>>Inactivo</option>
    </select>

   <div class="botones-materia">
    <button type="submit" class="btn-materia btn-materia-add">Guardar</button>
    <a href="indexmaterias.php" class="btn-materia-cancelar">Cancelar</a>
</div>


</form>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
 