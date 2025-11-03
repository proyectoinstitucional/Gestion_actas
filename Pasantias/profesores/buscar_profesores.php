<?php
require_once __DIR__ .'/../config/config.php';

$buscar = isset($_GET['buscar']) ? mysqli_real_escape_string($conn, trim($_GET['buscar'])) : '';

$query = "
    SELECT p.id_profesor, p.apellido, p.nombre, p.dni_profesor, p.email, p.estado,
           GROUP_CONCAT(m.nombre SEPARATOR ', ') AS materias
    FROM profesor p
    LEFT JOIN profesormateria pm ON p.id_profesor = pm.profesor_id
    LEFT JOIN materia m ON pm.materia_id = m.id_materia
    WHERE p.nombre LIKE '%$buscar%'
       OR p.apellido LIKE '%$buscar%'
       OR p.dni_profesor LIKE '%$buscar%'
       OR p.email LIKE '%$buscar%'
       OR p.estado LIKE '%$buscar%'
       OR m.nombre LIKE '%$buscar%'
    GROUP BY p.id_profesor
    ORDER BY p.apellido ASC
";

$result = mysqli_query($conn, $query);
if (!$result) die("Error en la consulta: " . mysqli_error($conn));

if (mysqli_num_rows($result) > 0): ?>
    <table class="table table-bordered table-hover text-center align-middle">
        <thead class="table-primary">
            <tr>
                <th>Apellido</th>
                <th>Nombre</th>
                <th>DNI</th>
                <th>Materia a Cargo</th>
                <th>Email</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= htmlspecialchars($row['apellido']) ?></td>
                <td><?= htmlspecialchars($row['nombre']) ?></td>
                <td><?= htmlspecialchars($row['dni_profesor']) ?></td>
                <td><?= htmlspecialchars($row['materias'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td>
                    <?php if (strtoupper($row['estado']) === 'ACTIVO'): ?>
                        <span class="badge bg-success">Activo</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Inactivo</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="editarprofesores.php?id=<?= $row['id_profesor'] ?>" class="btn btn-warning btn-sm">
                       ✏️ Editar
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="text-center text-muted">No se encontraron resultados.</p>
<?php endif;

mysqli_close($conn);
?>
