<?php
require_once __DIR__ . '/../config/config.php';
// include __DIR__ . '/../../includes/header.php';
echo '<link rel="stylesheet" href="css/materia.css?v=10">';
// include __DIR__ . '/../../includes/navbar.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"]);
    $plan = trim($_POST["plan_estudios"]);
    $anio = (int) $_POST["anio_cursada"];
    $estado = (int)$_POST["estado"]; 

    $sql = "INSERT INTO materia (nombre, plan_estudios, anio_cursada, estado) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo "<div class='alert alert-danger text-center mt-3'>
                ❌ Error en la preparación: " . htmlspecialchars($conn->error) . "
              </div>";
    } else {
        $estado = (int) $_POST["estado"];
        $stmt->bind_param("ssii", $nombre, $plan, $anio, $estado);

        if ($stmt->execute()) {
            echo "<div class='alert alert-success text-center mt-3'>
                    ✅ Materia añadida correctamente
                  </div>";
            header("refresh:1;url=indexmaterias.php");
        } else {
            echo "<div class='alert alert-danger text-center mt-3'>
                    ❌ Error al insertar: " . htmlspecialchars($stmt->error) . "
                  </div>";
        }
        $stmt->close();
    }

    $conn->close();
}
?>

<div class="materias-page container py-4">
    <h2 class="text-success fw-bold mb-4">➕ Añadir Nueva Materia</h2>

    <form method="POST" class="form-materia">
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre" placeholder="Ingrese nombre de la materia" required>

        <label for="plan_estudios">Plan de Estudios</label>
        <input type="text" name="plan_estudios" id="plan_estudios" placeholder="Ingrese plan" required>

        <label for="anio_cursada">Año de Cursada</label>
        <select name="anio_cursada" id="anio_cursada" required>
            <option value="">Seleccione un año</option>
            <option value="1">1° Año</option>
            <option value="2">2° Año</option>
            <option value="3">3° Año</option>
            <option value="4">4° Año</option>
            <option value="5">5° Año</option>
            <option value="6">6° Año</option>
            <option value="7">7° Año</option>
        </select>


        <label for="estado">Estado</label>
        <select name="estado" id="estado" required>
            <option value="1" selected>Activo</option>
            <option value="0">Inactivo</option>
        </select>

        <button type="submit" class="btn-materia btn-materia-add">Guardar Materia</button>
        <a href="indexmaterias.php" class="btn-materia btn-materia-cancelar">Cancelar</a>
    </form>

</div>