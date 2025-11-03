<?php
require_once __DIR__ . '/../config/config.php';





if (isset($_GET['query'])) {
    $query = trim($_GET['query']);

    $sql = "
    SELECT 
        a.*,
        GROUP_CONCAT(
            DISTINCT CONCAT_WS('|', act.tomo, act.folio)
            ORDER BY act.tomo, act.folio SEPARATOR ';'
        ) AS tomo_folio
    FROM alumno a
    LEFT JOIN participacion p ON a.dni = p.dni
    LEFT JOIN acta act ON p.id_acta = act.id_acta AND act.anulada = 0
    GROUP BY a.dni
    ORDER BY a.apellido ASC
";

    $stmt = $conn->prepare($sql);
    $likeQuery = "%{$query}%";
    $stmt->bind_param("sss", $likeQuery, $likeQuery, $likeQuery);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $dni = htmlspecialchars($row['dni']);
            $nombreCompleto = htmlspecialchars("{$row['apellido']}, {$row['nombre']}");
            $email = htmlspecialchars($row['email'] ?? '-');
            $telefono = htmlspecialchars($row['telefono'] ?? '-');
            $fecha = htmlspecialchars($row['fecha_nacimiento'] ?? '-');

            echo "
            <div class='card mb-3 shadow-sm alumno-card' 
                 style='cursor:pointer;' 
                 data-dni='{$dni}'
                 data-nombre='{$nombreCompleto}'
                 data-email='{$email}'
                 data-telefono='{$telefono}'
                 data-fecha='{$fecha}'>
                <div class='card-body'>
                    <h5 class='card-title'>{$nombreCompleto}</h5>
                    <p class='card-text'><strong>DNI:</strong> {$dni}</p>
                    <p class='card-text text-muted small'>Click para ver más información</p>
                </div>
            </div>";
        }
    } else {
        echo "<div class='alert alert-warning'>No se encontraron alumnos.</div>";
    }

    $stmt->close();
    $conn->close();
}
?>
<?php include __DIR__ . '/../includes/footer.php'; ?>