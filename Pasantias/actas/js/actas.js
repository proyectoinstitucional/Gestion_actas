document.addEventListener("DOMContentLoaded", () => {

    const tipoActa = document.getElementById("tipo_acta");
    const materiaSelect = document.getElementById("materia");
    const cursoInput = document.getElementById("curso");
    const profesorCantidad = document.getElementById("profesor_cantidad");
    const profesoresContainer = document.getElementById("profesores-container");
    const btnAgregarAlumno = document.getElementById("btnAgregarAlumno");
    const alumnosBody = document.getElementById("alumnos-body");
    const formActa = document.getElementById("formActa");

    // 🔹 1) Mostrar/ocultar campos según tipo de acta
    tipoActa.addEventListener("change", () => {
        const esColoquio = tipoActa.value === "coloquio";
        document.querySelectorAll(".div-coloquio").forEach(div => {
            div.style.display = esColoquio ? "block" : "none";
        });
    });

    // 🔹 2) Cargar materias desde backend
    fetch("ajax/obtener_materias.php")
        .then(res => res.json())
        .then(data => {
            materiaSelect.innerHTML = '<option value="">Seleccione una materia</option>';
            data.forEach(m => {
                materiaSelect.innerHTML += `<option value="${m.id_materia}">${m.nombre}</option>`;
            });
        })
        .catch(err => {
            console.error("Error cargando materias:", err);
            materiaSelect.innerHTML = '<option value="">Error al cargar materias</option>';
        });

    // 🔹 3) Cargar profesores según materia seleccionada
    materiaSelect.addEventListener("change", () => {
        const materiaId = materiaSelect.value;
        const cantidad = profesorCantidad.value || 1;
        if (materiaId) cargarProfesores(materiaId, cantidad);
    });

    // 🔹 4) Regenerar campos de profesores según cantidad
    profesorCantidad.addEventListener("change", () => {
        const materiaId = materiaSelect.value;
        if (materiaId) cargarProfesores(materiaId, profesorCantidad.value);
    });

    function cargarProfesores(materiaId, cantidad) {
        fetch(`ajax/obtener_profesores.php?materia_id=${materiaId}`)
            .then(res => res.json())
            .then(data => {
                profesoresContainer.innerHTML = "";
                for (let i = 1; i <= cantidad; i++) {
                    let select = document.createElement("select");
                    select.name = `profesor_${i}`;
                    select.required = true;
                    select.innerHTML = '<option value="">Seleccione profesor</option>';
                    data.forEach(p => {
                        select.innerHTML += `<option value="${p.id_profesor}">${p.apellido}, ${p.nombre}</option>`;
                    });
                    profesoresContainer.appendChild(select);
                }
            })
            .catch(err => {
                console.error("Error cargando profesores:", err);
            });
    }

    // 🔹 5) Agregar fila de alumno con límite
    btnAgregarAlumno.addEventListener("click", () => {

        // 🔹 Limitación: máximo 30 alumnos
        const filasActuales = alumnosBody.querySelectorAll("tr").length;
        if (filasActuales >= 30) {
            alert("⚠️ No se pueden agregar más de 30 alumnos en un acta.");
            return;
        }

        const fila = document.createElement("tr");
        fila.innerHTML = `
            <td style="position:relative;"><input type="text" class="dni-alumno" maxlength="11" required></td>
            <td><input type="text" class="apellido-alumno" placeholder="Apellido" required></td>
            <td><input type="text" class="nombre-alumno" placeholder="Nombre" required></td>
            <td><input type="number" class="nota-escrita" min="0" max="10"></td>
            <td><input type="number" class="nota-oral" min="0" max="10"></td>
            <td><input type="number" class="nota-final" min="0" max="10"></td>
            <td>
                <select class="condicion">
                    <option value="">Seleccione</option>
                    <option value="aprobado">Aprobado</option>
                    <option value="desaprobado">Desaprobado</option>
                    <option value="ausente">Ausente</option>
                </select>
            </td>
            <td><button type="button" class="btn-eliminar">❌</button></td>
        `;
        alumnosBody.appendChild(fila);
    });

    // 🔹 6) Eliminar fila alumno
    alumnosBody.addEventListener("click", (e) => {
        if (e.target.classList.contains("btn-eliminar")) {
            e.target.closest("tr").remove();
        }
    });

    // 🔹 7) Autocompletar alumno por DNI con lista de predicción
    alumnosBody.addEventListener("input", (e) => {
        if (!e.target.classList.contains("dni-alumno")) return;

        const dniInput = e.target;
        const dniValor = dniInput.value.trim();

        // Eliminar lista previa si existe
        let listaPrev = dniInput.nextElementSibling;
        if (listaPrev && listaPrev.classList.contains("lista-autocomplete")) {
            listaPrev.remove();
        }

        if (dniValor.length < 2 || !/^\d+$/.test(dniValor)) return;

        fetch(`ajax/buscar_alumno.php?dni=${dniValor}`)
            .then(res => res.json())
            .then(data => {
                const fila = dniInput.closest("tr");
                const apellidoInput = fila.querySelector(".apellido-alumno");
                const nombreInput = fila.querySelector(".nombre-alumno");

                if (!data || data.length === 0) {
                    apellidoInput.value = "";
                    nombreInput.value = "";
                    apellidoInput.readOnly = false;
                    nombreInput.readOnly = false;
                    return;
                }

                const exactos = data.filter(a => a.dni === dniValor);
                if (exactos.length > 1) {
                    alert("⚠️ Hay más de un alumno con este DNI exacto. No se puede crear el acta.");
                    dniInput.value = "";
                    apellidoInput.value = "";
                    nombreInput.value = "";
                    return;
                }

                if (exactos.length === 1) {
                    const alumno = exactos[0];
                    apellidoInput.value = alumno.apellido;
                    nombreInput.value = alumno.nombre;
                    apellidoInput.readOnly = true;
                    nombreInput.readOnly = true;
                    return;
                }

                const lista = document.createElement("ul");
                lista.className = "lista-autocomplete";
                Object.assign(lista.style, {
                    position: "absolute",
                    background: "#fff",
                    border: "1px solid #ccc",
                    listStyle: "none",
                    padding: "0",
                    margin: "0",
                    width: "100%",
                    maxHeight: "150px",
                    overflowY: "auto",
                    zIndex: "1000"
                });

                data.forEach(alumno => {
                    const item = document.createElement("li");
                    item.textContent = `${alumno.apellido}, ${alumno.nombre} (${alumno.dni})`;
                    item.style.padding = "5px";
                    item.style.cursor = "pointer";
                    item.addEventListener("click", () => {
                        dniInput.value = alumno.dni;
                        apellidoInput.value = alumno.apellido;
                        nombreInput.value = alumno.nombre;
                        apellidoInput.readOnly = true;
                        nombreInput.readOnly = true;
                        lista.remove();
                    });
                    lista.appendChild(item);
                });

                dniInput.parentElement.appendChild(lista);
            })
            .catch(err => console.error(err));
    });

    // 🔹 8) Cerrar lista si se hace click fuera
    document.addEventListener("click", (e) => {
        document.querySelectorAll(".lista-autocomplete").forEach(l => l.remove());
    });

    // 🔹 9) Validar fecha (no posterior a hoy)
    const fechaInput = document.getElementById("fecha");
    fechaInput.addEventListener("change", () => {
        const hoy = new Date().toISOString().split("T")[0];
        if (fechaInput.value > hoy) {
            alert("La fecha no puede ser posterior a hoy.");
            fechaInput.value = hoy;
        }
    });

    // 🔹 10) Enviar formulario por AJAX
    formActa.addEventListener("submit", (e) => {
        e.preventDefault();

        if (!validarFormulario()) return;

        const formData = new FormData(formActa);
        // 🔹 Validar que no se repitan los profesores seleccionados
        const selectsProfesores = profesoresContainer.querySelectorAll("select");
        const valoresProfesores = Array.from(selectsProfesores)
            .map(sel => sel.value)
            .filter(v => v !== "");

        const repetidos = valoresProfesores.filter((v, i, arr) => arr.indexOf(v) !== i);

        if (repetidos.length > 0) {
            alert("⚠️ No se puede guardar el acta: hay profesores repetidos.");
            return;
        }


        const alumnos = [];
        document.querySelectorAll("#alumnos-body tr").forEach(tr => {
            alumnos.push({
                dni: tr.querySelector(".dni-alumno").value,
                apellido: tr.querySelector(".apellido-alumno").value,
                nombre: tr.querySelector(".nombre-alumno").value,
                nota_escrita: tr.querySelector(".nota-escrita").value || 0,
                nota_oral: tr.querySelector(".nota-oral").value || 0,
                nota_final: tr.querySelector(".nota-final").value || 0,
                condicion: tr.querySelector(".condicion").value
            });
        });
        formData.append("alumnos", JSON.stringify(alumnos));

        fetch("ajax/guardar_acta.php", {
            method: "POST",
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert("✅ Acta guardada correctamente.");
                    formActa.reset();
                    alumnosBody.innerHTML = "";
                    profesoresContainer.innerHTML = "";
                } else {
                    alert("⚠️ Error: " + data.message);
                }
            })
            .catch(err => {
                console.error("Error al guardar acta:", err);
                alert("Ocurrió un error al intentar guardar el acta.");
            });
    });

    // 🔹 Validación básica
    function validarFormulario() {
        const errores = [];

        const tipo = tipoActa.value;
        const materia = materiaSelect.value;
        const curso = cursoInput.value;
        const fecha = fechaInput.value;
        const tomo = document.getElementById("tomo").value;
        const folio = document.getElementById("folio").value;

        if (!tipo) errores.push("Debe seleccionar el tipo de acta.");
        if (!materia) errores.push("Debe seleccionar una materia.");
        if (!curso || curso < 1 || curso > 7) errores.push("El curso debe estar entre 1 y 7.");
        if (!fecha) errores.push("Debe ingresar una fecha válida.");
        if (!tomo || tomo <= 0) errores.push("Debe ingresar un número de tomo válido.");
        if (!folio || folio <= 0 || folio > 200) errores.push("Debe ingresar un número de folio entre 1 y 200.");

        if (errores.length > 0) {
            alert("Se encontraron los siguientes errores:\n- " + errores.join("\n- "));
            return false;
        }

        return confirm("¿Revisaste los datos? Una vez guardada el acta solo puede ser anulada.");
    }

});
