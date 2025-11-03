<?php
// =========================
// 📄 ajax/obtener_materias.php
// =========================

// Evitar caché y definir salida como JSON
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

require_once __DIR__ . '/../../config/db_connect.php';

try {
    // Consulta sin campo "estado"
    $sql = "SELECT id_materia, nombre FROM materia WHERE estado=1 ORDER BY nombre ASC";
    $result = $conn->query($sql);

    $materias = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $materias[] = [
                'id_materia' => $row['id_materia'],
                'nombre'     => $row['nombre']
            ];
        }
    }

    echo json_encode($materias, JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    // En caso de error, devolver JSON de error
    echo json_encode([
        'error' => true,
        'mensaje' => 'Error al obtener materias: ' . $e->getMessage()
    ]);
}
