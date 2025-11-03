<?php
// =========================
// 📄 ajax/buscar_alumno.php
// Devuelve los datos de un alumno según DNI parcial
// =========================

// Evitar caché y definir salida JSON
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

require_once __DIR__ . '/../../config/db_connect.php';

// Validar que se recibió el parámetro dni
if (!isset($_GET['dni']) || empty($_GET['dni'])) {
    echo json_encode([]);
    exit;
}

$dni_input = $_GET['dni'];

// Asegurarse que solo sean números
if (!preg_match('/^\d+$/', $dni_input)) {
    echo json_encode([]);
    exit;
}

try {
    // Buscar alumnos cuyo DNI empieza con lo ingresado (máx 10 resultados para autocompletado)
    $sql = "SELECT dni, apellido, nombre FROM alumno WHERE dni LIKE ? ORDER BY apellido, nombre LIMIT 10";
    $stmt = $conn->prepare($sql);
    $like_param = $dni_input . '%';
    $stmt->bind_param("s", $like_param);
    $stmt->execute();
    $result = $stmt->get_result();

    $alumnos = [];

    while ($row = $result->fetch_assoc()) {
        $alumnos[] = [
            'dni'      => $row['dni'],
            'apellido' => $row['apellido'],
            'nombre'   => $row['nombre']
        ];
    }

    echo json_encode($alumnos, JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    echo json_encode([
        'error'   => true,
        'mensaje' => 'Error al buscar alumno: ' . $e->getMessage()
    ]);
}
