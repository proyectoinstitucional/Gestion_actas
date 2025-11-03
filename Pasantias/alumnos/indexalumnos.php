<?php
require_once __DIR__ . '/../config/config.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';

if (isset($_GET['msg']) && $_GET['msg'] === 'ok'): ?>
    <div class="alert alert-success text-center mt-4">
        ✅ Alumno agregado correctamente.
    </div>
<?php endif; ?>
<link rel="stylesheet" href="css/alumnos.css">
<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<div class="contenedor-volver">
    <a href="../index.php" class="btn-volver">⬅ Volver</a>
</div>

<div class="container-fluid mt-5">
    <div class="row justify-content-end mb-4">
        <div class="col-md-4 text-end">
            <input type="text" id="buscarAlumno" class="form-control form-control-lg mb-3"
                placeholder="Buscar alumno...">
            <a href="formalumnos.php" class="btn btn-success btn-lg mt-2">➕ Agregar Alumno</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div id="resultadoAlumnos" class="scroll-container">
                <?php
                // ✅ Consulta SQL actualizada con pares Tomo|Folio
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
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0):
                    while ($row = $result->fetch_assoc()): ?>
                        <div class="card mb-3 shadow-sm alumno-card"
                            data-id="<?= htmlspecialchars($row['dni'], ENT_QUOTES); ?>"
                            data-nombre="<?= htmlspecialchars($row['nombre'], ENT_QUOTES); ?>"
                            data-apellido="<?= htmlspecialchars($row['apellido'], ENT_QUOTES); ?>"
                            data-dni="<?= htmlspecialchars($row['dni'], ENT_QUOTES); ?>"
                            data-email="<?= htmlspecialchars($row['email'] ?? '-', ENT_QUOTES); ?>"
                            data-telefono="<?= htmlspecialchars($row['telefono'] ?? '-', ENT_QUOTES); ?>"
                            data-fecha="<?= htmlspecialchars($row['fecha_nacimiento'] ?? '-', ENT_QUOTES); ?>"
                            data-dom="<?= htmlspecialchars($row['domicilio'] ?? '-', ENT_QUOTES); ?>"
                            data-tomofolio="<?= htmlspecialchars($row['tomo_folio'] ?? '', ENT_QUOTES); ?>">
                            <div class="card-body">
                                <h5 class="card-title mb-1">
                                    <?= htmlspecialchars($row['apellido'] . ', ' . $row['nombre'], ENT_QUOTES); ?>
                                </h5>
                                <p class="card-text text-muted mb-0">
                                    DNI: <?= htmlspecialchars($row['dni'], ENT_QUOTES); ?>
                                </p>
                                <p class="card-text text-muted mb-0">
                                    Email: <?= htmlspecialchars($row['email'] ?? '-', ENT_QUOTES); ?>
                                </p>
                            </div>
                        </div>
                    <?php endwhile;
                else: ?>
                    <p class="text-muted">No hay alumnos registrados.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal de información del alumno -->
<div class="modal fade" id="modalAlumno" tabindex="-1" aria-labelledby="modalAlumnoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-primary text-white text-center">
                <h5 class="modal-title w-100" id="modalAlumnoLabel">
                    <span id="modalNombre"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="modalAlumnoBody"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const buscar = document.getElementById("buscarAlumno");
    const contenedor = document.getElementById("resultadoAlumnos");
    const modal = new bootstrap.Modal(document.getElementById("modalAlumno"));
    const modalBody = document.getElementById("modalAlumnoBody");
    const modalNombre = document.getElementById("modalNombre");
    const originalHTML = contenedor.innerHTML;

    buscar.addEventListener("input", function () {
        const query = this.value.trim();
        if (!query) {
            contenedor.innerHTML = originalHTML;
            activarEventosTarjetas();
            return;
        }
        fetch("autocomplete_alumnos.php?query=" + encodeURIComponent(query))
            .then(res => res.text())
            .then(html => {
                contenedor.innerHTML = html;
                activarEventosTarjetas();
            })
            .catch(() => {
                contenedor.innerHTML = "<div class='alert alert-danger'>Error al buscar alumnos.</div>";
            });
    });

    function activarEventosTarjetas() {
        document.querySelectorAll(".alumno-card").forEach(card => {
            card.addEventListener("click", () => {
                const nombre = card.dataset.nombre || "-";
                const apellido = card.dataset.apellido || "-";
                const dni = card.dataset.dni || "-";
                const email = card.dataset.email || "-";
                const telefono = card.dataset.telefono || "-";
                const fecha = card.dataset.fecha || "-";
                const domicilio = card.dataset.dom || "-";
                const tomoFolioRaw = card.dataset.tomofolio || "";
                let tablaTomoFolio = "<p class='text-muted'>Sin registros en actas</p>";

                // ✅ Construir tabla Tomo/Folio si existen datos
                if (tomoFolioRaw) {
                    const pares = tomoFolioRaw.split(";").map(p => p.split("|"));
                    tablaTomoFolio = `
                        <table class="table table-bordered table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tomo</th>
                                    <th>Folio</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${pares.map(p => `<tr><td>${p[0]}</td><td>${p[1]}</td></tr>`).join("")}
                            </tbody>
                        </table>
                    `;
                }

                modalNombre.textContent = `${apellido}, ${nombre}`;

                modalBody.innerHTML = `
                    <div class="container-fluid">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p><strong>DNI:</strong> ${dni}</p>
                                <p><strong>Email:</strong> ${email}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Teléfono:</strong> ${telefono}</p>
                                <p><strong>Fecha de nacimiento:</strong> ${fecha}</p>
                            </div>
                        </div>
                        <p><strong>Domicilio:</strong> ${domicilio}</p>
                        <hr>
                        <h6 class="fw-bold text-primary text-center mb-3">Actas en las que aparece</h6>
                        ${tablaTomoFolio}
                    </div>
                `;
                modal.show();
            });
        });
    }

    document.addEventListener("hidden.bs.modal", () => {
        document.querySelectorAll(".modal-backdrop").forEach(b => b.remove());
        document.body.classList.remove("modal-open");
        document.body.style = "";
    });

    activarEventosTarjetas();
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
