<?php
require_once __DIR__ . '/config/config.php';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- Vinculamos el nuevo CSS -->
<link rel="stylesheet" href="index.css">

<main class="home-container">

    <section class="cards-section">
        <div class="card-home gray">
            <h2>Visor de Actas</h2>
            <p>Creá actas nuevas o visualizá las que han sido creadas.</p>
            <a href="actas/indexactas.php" class="btn-visit">Visitar</a>
        </div>

        <div class="card-home red">
            <h2>Gestión de Alumnos</h2>
            <p>Consultá, editá o agregá nuevos alumnos al sistema. Mantené actualizada la base de datos institucional.</p>
            <a href="alumnos/indexalumnos.php" class="btn-visit">Visitar</a>
        </div>

        <div class="card-home gray">
            <h2>Gestión de Materias</h2>
            <p>Organizá las materias según plan de estudios y año de cursada. Vinculalas con los profesores.</p>
            <a href="materias/indexmaterias.php" class="btn-visit">Visitar</a>
        </div>

        <div class="card-home red">
            <h2>Gestión de Profesores</h2>
            <p>Accedé a la información de los profesores activos y administrá sus asignaciones de materias.</p>
            <a href="profesores/indexprofesores.php" class="btn-visit">Visitar</a>
        </div>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
