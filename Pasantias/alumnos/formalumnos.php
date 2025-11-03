<?php
require_once __DIR__ . '/../config/config.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link href="css/formalumnos.css" rel="stylesheet">
<div class="contenedor-volver">
    <a href="indexalumnos.php" class="btn-volver">⬅ Volver</a>
</div>
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // --- Captura y limpieza de datos ---
    $dni = trim($_POST['dni']);
    $apellido = trim($_POST['apellido']);
    $nombre = trim($_POST['nombre']);
    $fecha_nacimiento = !empty($_POST['fecha_nacimiento']) ? $_POST['fecha_nacimiento'] : null;
    $email = !empty($_POST['email']) ? trim($_POST['email']) : null;
    $telefono = !empty($_POST['telefono']) ? trim($_POST['telefono']) : null;
    $domicilio = !empty($_POST['domicilio']) ? trim($_POST['domicilio']) : null;

    // --- Validaciones ---
    if (empty($dni) || empty($apellido) || empty($nombre)) {
        $error = "Por favor, complete los campos obligatorios (DNI, Apellido y Nombre).";
    } elseif (!preg_match('/^\d{7,8}$/', str_replace([' ', '-'], '', $dni))) {
        $error = "El DNI debe tener entre 7 y 8 dígitos (sin contar espacios o guiones).";
    } elseif (strlen($apellido) > 100 || strlen($nombre) > 100) {
        $error = "El apellido y el nombre no pueden superar los 100 caracteres.";
    } elseif ($email && strlen($email) > 150) {
        $error = "El email no puede superar los 150 caracteres.";
    } elseif ($telefono && strlen($telefono) > 50) {
        $error = "El teléfono no puede superar los 50 caracteres.";
    } else {
        // --- Inserción en base de datos ---
        $stmt = $conn->prepare("
            INSERT INTO alumno (dni, apellido, nombre, fecha_nacimiento, email, telefono, domicilio, fecha_alta)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->bind_param("issssss", $dni, $apellido, $nombre, $fecha_nacimiento, $email, $telefono, $domicilio);

        if ($stmt->execute()) {
            header("Location: indexalumnos.php?msg=ok");
            exit;
        } else {
            $error = "Error al guardar el alumno. Verifique que el DNI no esté duplicado.";
        }

        $stmt->close();
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Agregar Nuevo Alumno</h4>
                </div>

                <div class="card-body">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" id="formAlumno">
                        <!-- DNI -->
                        <div class="mb-3">
                            <label for="dni" class="form-label">DNI *</label>
                            <input type="text" name="dni" id="dni" class="form-control" required maxlength="12"
                                oninput="this.value=this.value.replace(/[^0-9 -]/g,'');">
                        </div>

                        <!-- Apellido -->
                        <div class="mb-3">
                            <label for="apellido" class="form-label">Apellido *</label>
                            <input type="text" name="apellido" id="apellido" class="form-control" required
                                maxlength="100" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s]+"
                                title="Solo se permiten letras y espacios.">
                        </div>

                        <!-- Nombre -->
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre *</label>
                            <input type="text" name="nombre" id="nombre" class="form-control" required maxlength="100"
                                pattern="[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s]+" title="Solo se permiten letras y espacios.">
                        </div>

                        <!-- Fecha de Nacimiento -->
                        <div class="mb-3">
                            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                            <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control">
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control" maxlength="150">
                        </div>

                        <!-- Teléfono -->
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" name="telefono" id="telefono" class="form-control" maxlength="50"
                                oninput="this.value=this.value.replace(/[^0-9 -]/g,'');">
                        </div>

                        <!-- Domicilio -->
                        <div class="mb-3">
                            <label for="domicilio" class="form-label">Domicilio</label>
                            <input type="text" name="domicilio" id="domicilio" class="form-control" maxlength="150">
                        </div>

                        <div class="text-end">
                            <a href="indexalumnos.php" class="btn btn-secondary">⬅ Volver</a>
                            <button type="submit" class="btn btn-success">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById("formAlumno").addEventListener("keydown", function (e) {
        if (e.key === "Enter") {
            const tag = e.target.tagName.toLowerCase();
            if (["input", "select", "textarea"].includes(tag)) {
                e.preventDefault();
                const focusable = Array.from(this.querySelectorAll("input, select, textarea, button"));
                const index = focusable.indexOf(e.target);
                if (index > -1 && index < focusable.length - 1) {
                    focusable[index + 1].focus();
                }
            }
        }
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>