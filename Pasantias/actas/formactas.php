<?php
require_once __DIR__ . '../../config/config.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<link rel="stylesheet" href="css/estiloactas.css">

<main class="home-container">
    <div class="contenedor-volver">
        <a href="indexactas.php" class="btn-volver">⬅ Volver</a>
    </div>
    <h1 class="titulo-formulario">Crear Nueva Acta</h1>

    <form id="formActa" class="form-acta">

        <!-- Tipo de Acta + Tomo + Folio -->
        <div class="tipo-tomo-folio">
            <div class="form-group">
                <label for="tipo_acta">Tipo de Acta:</label>
                <select id="tipo_acta" name="tipo_acta" required>
                    <option value="">Seleccione...</option>
                    <option value="examen">Examen</option>
                    <option value="coloquio">Coloquio</option>
                </select>
            </div>

            <div class="form-group">
                <label for="tomo">Tomo:</label>
                <input type="number" id="tomo" name="tomo" min="1" required>
            </div>

            <div class="form-group">
                <label for="folio">Folio:</label>
                <input type="number" id="folio" name="folio" min="1" max="200" required>
            </div>
        </div>
        <!-- Encabezado (dinámico según tipo) -->
        <section id="encabezado-section">
            <div class="form-group">
                <label for="establecimiento">Establecimiento:</label>
                <input type="text" id="establecimiento" name="establecimiento" value="IPET 363" readonly>
            </div>

            <div class="form-group">
                <label for="materia">Materia:</label>
                <select id="materia" name="materia" required>
                    <option value="">Cargando materias...</option>
                </select>
            </div>

            <div class="form-group">
                <label for="curso">Curso:</label>
                <input type="number" id="curso" name="curso" min="1" max="7" required>
            </div>

            <div class="form-group div-coloquio" style="display:none;">
                <label for="division">División:</label>
                <select id="division" name="division">
                    <option value="">Seleccione...</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>
            </div>

            <div class="form-group div-coloquio" style="display:none;">
                <label for="turno">Turno:</label>
                <select id="turno" name="turno">
                    <option value="">Seleccione...</option>
                    <option value="Mañana">Mañana</option>
                    <option value="Tarde">Tarde</option>
                </select>
            </div>

            <div class="form-group">
                <label for="fecha">Fecha:</label>
                <input type="date" id="fecha" name="fecha" required>
            </div>

            <div class="form-group">
                <label for="profesor_cantidad">Cantidad de Profesores:</label>
                <input type="number" id="profesor_cantidad" name="profesor_cantidad" min="1" max="5" required>
            </div>

            <div id="profesores-container"></div>
        </section>

        <hr>

        <!-- Tabla de alumnos -->
        <section id="tabla-alumnos">
            <h3>Listado de Alumnos</h3>
            <table id="tablaActa">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Apellido</th>
                        <th>Nombre</th>
                        <th>Escrito</th>
                        <th>Oral</th>
                        <th>Calf. Definitiva</th>
                        <th>Condición</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody id="alumnos-body">
                    <!-- Filas dinámicas -->
                </tbody>
            </table>
            <button type="button" id="btnAgregarAlumno" class="btn-agregar">+ Agregar Alumno</button>
        </section>

        <hr>



        <!-- Botón guardar -->
        <button type="submit" id="btnGuardarActa" class="btn-guardar">Guardar Acta</button>

    </form>

</main>

<script src="js/actas.js"></script>

<?php
include __DIR__ . '/../includes/footer.php';
?>