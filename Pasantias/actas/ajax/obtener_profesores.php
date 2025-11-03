<?php
// =========================
// 📄 ajax/obtener_profesores.php
// Devuelve los profesores activos para una materia dada
// =========================

// Evitar caché y definir salida JSON
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

require_once __DIR__ . '/../../config/db_connect.php';

// Validar que se recibió el parámetro materia_id
if (!isset($_GET['materia_id']) || empty($_GET['materia_id'])) {
    echo json_encode([]);
    exit;
}

$materia_id = intval($_GET['materia_id']);

try {
    // Consulta para obtener los profesores activos que tienen relación con la materia
    $sql = "
        SELECT p.id_profesor, p.apellido, p.nombre
        FROM profesor p
        INNER JOIN profesormateria pm ON p.id_profesor = pm.profesor_id
        WHERE pm.materia_id = ? AND p.estado = 'activo'
        ORDER BY p.apellido ASC, p.nombre ASC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $materia_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $profesores = [];

    while ($row = $result->fetch_assoc()) {
        $profesores[] = [
            'id_profesor' => $row['id_profesor'],
            'apellido'    => $row['apellido'],
            'nombre'      => $row['nombre']
        ];
    }

    echo json_encode($profesores, JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    echo json_encode([
        'error' => true,
        'mensaje' => 'Error al obtener profesores: ' . $e->getMessage()
    ]);
}
