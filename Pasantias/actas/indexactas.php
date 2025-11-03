<?php
require_once __DIR__ . '/../config/config.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<link rel="stylesheet" href="css/indexacta.css">

<main class="home-container">
    <div class="contenedor-volver">
        <a href="../index.php" class="btn-volver">⬅ Volver</a>
    </div>
    <!-- Sección de bienvenida -->
    <section class="hero-section">
        <div class="hero-content">
            <h1>Gestión de Actas</h1>
            <p>Creá y consultá actas de exámenes y coloquios fácilmente.</p>
        </div>
    </section>

    <!-- Sección de tarjetas -->
    <section class="cards-section">
        <div class="card red">
            <h2>Crear Acta</h2>
            <p>Completá los datos y generá una nueva acta de examen o coloquio.</p>
            <a href="formactas.php" class="btn-visit">[ Ir a Crear Acta ]</a>
        </div>

        <div class="card gray">
            <h2>Actas de Coloquio</h2>
            <p>Consultá, imprimí o modificá las actas correspondientes a coloquios.</p>
            <a href="listar/actas_coloquio.php" class="btn-visit">[ Ver Actas de Coloquio ]</a>
        </div>

        <div class="card red">
            <h2>Actas de Exámenes</h2>
            <p>Accedé al historial de actas de exámenes finales y parciales.</p>
            <a href="listar/actas_examen.php" class="btn-visit">[ Ver Actas de Exámenes ]</a>
        </div>
    </section>
</main>

<?php

include __DIR__ . '/../includes/footer.php';

?>