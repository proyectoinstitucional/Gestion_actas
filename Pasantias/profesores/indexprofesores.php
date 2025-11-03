<?php
require_once __DIR__ . '/../config/config.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<link rel="stylesheet" href="css/style_indexprofesores.css">

<div class="profesores-container mt-4">
    <div class="profesores-header">
        <h2 class="profesores-titulo">📋 Listado de Profesores</h2>
        <div class="profesores-volver">
            <a href="../index.php" class="btn-volver">⬅ Volver</a>
        </div>
        
    </div>

    <div class="profesores-acciones text-end mb-3">
        <a href="añadirprofesores.php" class="btn-nuevo-profesor">
            ➕ Añadir Nuevo Profesor
        </a>
    </div>

    <div class="profesores-buscador mb-3 d-flex justify-content-center">
        <input type="text" id="busqueda" class="input-busqueda"
            placeholder="Buscar por nombre, apellido, DNI, materia o estado...">
    </div>

    <div id="resultado" class="profesores-tabla-container">
        <?php
        $query = "
            SELECT p.id_profesor, p.apellido, p.nombre, p.dni_profesor, p.email, p.estado,
                   GROUP_CONCAT(m.nombre SEPARATOR ', ') AS materias
            FROM profesor p
            LEFT JOIN profesormateria pm ON p.id_profesor = pm.profesor_id
            LEFT JOIN materia m ON pm.materia_id = m.id_materia
            GROUP BY p.id_profesor
            ORDER BY p.apellido ASC
        ";

        $result = mysqli_query($conn, $query);
        if (!$result)
            die('Error en la consulta: ' . mysqli_error($conn));

        if (mysqli_num_rows($result) > 0): ?>
            <table class="tabla-profesores table table-bordered table-hover text-center align-middle">
                <thead class="tabla-profesores-header">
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
                                    <span class="estado-activo">Activo</span>
                                <?php else: ?>
                                    <span class="estado-inactivo">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="editarprofesores.php?id=<?= $row['id_profesor'] ?>" class="btn-editar-profesor">
                                     Editar
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="profesores-sin-registros">No hay profesores registrados.</p>
        <?php endif; ?>
    </div>
</div>

<script>
    document.getElementById("busqueda").addEventListener("keyup", function () {
        const valor = this.value.trim();
        const xhr = new XMLHttpRequest();
        xhr.open("GET", "buscar_profesores.php?buscar=" + encodeURIComponent(valor), true);
        xhr.onload = function () {
            if (xhr.status === 200) {
                document.getElementById("resultado").innerHTML = xhr.responseText;
            }
        };
        xhr.send();
    });
</script>

<?php include '../includes/footer.php'; ?>
<?php mysqli_close($conn); ?>
