<?php
require_once __DIR__ . '/../config/config.php';
include __DIR__ . '/../includes/header.php';
echo '<link rel="stylesheet" href="css/materia.css?v=10">';
include __DIR__ . '/../includes/navbar.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Consultar materias (activas e inactivas)
$consulta = "SELECT id_materia, nombre, plan_estudios, anio_cursada, estado FROM materia";

$result = $conn->query($consulta);
?>


<div class="materias-page container py-4">
    <div class="contenedor-volver">
        <a href="../index.php" class="btn-volver">⬅ Volver</a>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary fw-bold">Gestión de Materias</h2>
        <a href="añadirmaterias.php" class="btn-materia btn-materia-add">+ Añadir Materia</a>

    </div>

    <div class="row">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card materia-card shadow-sm">
                        <div class="card-body">

                            <!-- LOGO INSTITUCIONAL -->
                            <img src="../includes/logo.jpg" class="logo-materia" alt="Logo">

                            <h5 class="card-title fw-bold text-dark">
                                <?php echo htmlspecialchars($row['nombre']); ?>
                            </h5>

                            <p class="card-text">
                                <strong>Plan de estudios:</strong> <?php echo htmlspecialchars($row['plan_estudios']); ?><br>
                                <strong>Año de cursada:</strong> <?php echo htmlspecialchars($row['anio_cursada']); ?><br>
                                <strong>Estado:</strong>
                                <span class="badge 
                        <?php echo ($row['estado'] == '1') ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo ($row['estado'] == '1') ? 'Activo' : 'Inactivo'; ?>
                                </span>

                            </p>
                            <div class="d-flex justify-content-between">
                                <a href="editarmaterias.php?id=<?php echo $row['id_materia']; ?>"
                                    class="btn btn-primary btn-sm">Editar</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>

        <?php else: ?>
            <p class="text-center text-muted">No hay materias registradas.</p>
        <?php endif; ?>
    </div>
</div>

<?php

include __DIR__ . '/../includes/footer.php';


?>