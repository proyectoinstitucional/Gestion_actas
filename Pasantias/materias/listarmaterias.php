<?php
require_once __DIR__ . '/../config/config.php';
include __DIR__ . '/../includes/header.php';
echo '<link rel="stylesheet" href="css/materia.css?v=10">';
include __DIR__ . '/../../includes/navbar.php';

$sql = "SELECT id_materia, nombre, plan_estudios, anio_cursada, estado 
        FROM materia 
        ORDER BY anio_cursada ASC";

$result = $conn->query($sql);
?>

<div class="container py-4">
    <h2 class="text-primary fw-bold mb-4">Listado de Materias</h2>

    <table class="table table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Plan de Estudios</th>
                <th>Año</th>
                <th>Estado</th>

            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id_materia']; ?></td>
                    <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($row['plan_estudios']); ?></td>
                    <td><?php echo htmlspecialchars($row['anio_cursada']); ?></td>
                    <td><?php echo ($row['estado'] == "Activo") 
                             ? "<span class='badge bg-success'>Activo</span>" 
                            : "<span class='badge bg-secondary'>Inactivo</span>"; 
    ?>
</td>

                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>


