<?php
// ajax/guardar_acta.php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/db_connect.php';

// --- Recibir datos ---
$tipo = $_POST['tipo_acta'] ?? '';
$establecimiento = $_POST['establecimiento'] ?? '';
$materia_id = $_POST['materia'] ?? '';
$curso = $_POST['curso'] ?? '';
$division = $_POST['division'] ?? null;
$turno = $_POST['turno'] ?? null;
$fecha = $_POST['fecha'] ?? '';
$tomo = $_POST['tomo'] ?? '';
$folio = $_POST['folio'] ?? '';
$profesores = [];
$alumnos = json_decode($_POST['alumnos'] ?? '[]', true);

for ($i=1; $i <= ($_POST['profesor_cantidad'] ?? 0); $i++) {
    if(!empty($_POST["profesor_$i"])) $profesores[] = $_POST["profesor_$i"];
}

// --- Validaciones básicas ---
$errores = [];

if(!$tipo) $errores[] = "Debe seleccionar tipo de acta";
if(!$materia_id) $errores[] = "Debe seleccionar materia";
if(!$curso || $curso < 1 || $curso > 7) $errores[] = "Curso inválido";
if(!$fecha) $errores[] = "Debe ingresar fecha";
if(!$tomo || $tomo <= 0) $errores[] = "Tomo inválido";
if(!$folio || $folio <= 0 || $folio > 200) $errores[] = "Folio inválido";
if(count($profesores) == 0) $errores[] = "Debe asignar al menos un profesor";
if(count($alumnos) == 0) $errores[] = "Debe ingresar al menos un alumno";

// Validar alumnos duplicados
$dnis = array_map(fn($a)=>$a['dni'], $alumnos);
if(count($dnis) !== count(array_unique($dnis))){
    $errores[] = "Hay alumnos duplicados por DNI";
}

// Validar notas y condición
foreach($alumnos as $a){
    if($a['condicion'] !== 'ausente'){
        foreach(['nota_escrita','nota_oral','nota_final'] as $nota){
            if($a[$nota] !== '' && ($a[$nota] < 1 || $a[$nota] > 10)){
                $errores[] = "Notas de alumno {$a['dni']} fuera de rango 1-10";
            }
        }
    }
}

if($errores){
    echo json_encode(['success'=>false, 'message'=>implode(", ", $errores)]);
    exit;
}

// --- Validar tomo+folio únicos ---
$stmt = $conn->prepare("SELECT COUNT(*) as c FROM acta WHERE tomo=? AND folio=?");
$tomo = (int)$tomo;
$folio = (int)$folio;
$stmt->bind_param("ii", $tomo, $folio);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
if($res['c'] > 0){
    echo json_encode(['success'=>false,'message'=>"Ya existe un acta con Tomo $tomo y Folio $folio"]);
    exit;
}

// --- Guardar acta ---
$stmt = $conn->prepare("INSERT INTO acta (tipo, establecimiento, fecha, materia_id, curso, division, turno, ciclo, tomo, folio, anulada, fecha_creacion) VALUES (?,?,?,?,?,?,?,?,?,?,0,NOW())");
$materia_id = (int)$materia_id;
$curso = (int)$curso;
$ciclo = ($curso <= 3) ? 'Basico' : 'Especializado';
$stmt->bind_param("sssiisssii", $tipo, $establecimiento, $fecha, $materia_id, $curso, $division, $turno, $ciclo, $tomo, $folio);
if(!$stmt->execute()){
    echo json_encode(['success'=>false,'message'=>"Error al guardar acta"]);
    exit;
}
$acta_id = $stmt->insert_id;

// --- Guardar profesores ---
foreach($profesores as $p){
    $stmt = $conn->prepare("INSERT INTO actaprofesor (id_acta, profesor_id) VALUES (?,?)");
    $stmt->bind_param("ii",$acta_id,$p);
    $stmt->execute();
}

// --- Guardar alumnos ---
foreach($alumnos as $a){
    // Verificar si existe alumno
    $stmt = $conn->prepare("SELECT dni FROM alumno WHERE dni=?");
    $stmt->bind_param("s",$a['dni']);
    $stmt->execute();
    $res = $stmt->get_result();
    if($res->num_rows === 0){
        // Crear alumno nuevo
        $stmt_insert = $conn->prepare("INSERT INTO alumno (dni, apellido, nombre, fecha_alta) VALUES (?,?,?,NOW())");
        $stmt_insert->bind_param("sss",$a['dni'],$a['apellido'],$a['nombre']);
        $stmt_insert->execute();
    }

    // Guardar participación
    $stmt_insert = $conn->prepare("INSERT INTO participacion (id_acta,dni,nota_escrita_num,nota_oral_num,nota_final_num,condicion) VALUES (?,?,?,?,?,?)");
    $stmt_insert->bind_param("isssss", $acta_id, $a['dni'], $a['nota_escrita'], $a['nota_oral'], $a['nota_final'], $a['condicion']);
    $stmt_insert->execute();
}

// --- Resumen acta ---
$presentes = 0; $aprobados=0; $desaprobados=0; $ausentes=0;
foreach($alumnos as $a){
    switch($a['condicion']){
        case 'aprobado': $aprobados++; $presentes++; break;
        case 'desaprobado': $desaprobados++; $presentes++; break;
        case 'ausente': $ausentes++; break;
    }
}
$stmt = $conn->prepare("INSERT INTO resumenacta (id_acta,presentes_num,ausentes_num,aprobados_num,desaprobados_num) VALUES (?,?,?,?,?)");
$stmt->bind_param("iiiii",$acta_id,$presentes,$ausentes,$aprobados,$desaprobados);
$stmt->execute();

// --- Todo OK ---
echo json_encode(['success'=>true]);
exit;
?>
