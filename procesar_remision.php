<?php
$conex = mysqli_connect("localhost", "root", "", "parvularia1");

if (!$conex) {
   
    error_log("Error de conexión a la base de datos: " . mysqli_connect_error());
    die("Error de conexión a la base de datos.");
}


$url_exito = 'exito_remision.html'; 
$url_error = 'error_reportee.html'; 


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
 
    header("Location: $url_error?msg=metodo_invalido");
    exit;
}


$ce_remitente = mysqli_real_escape_string($conex, $_POST['ce_remitente'] ?? ''); 
$nombre_estudiante_completo = mysqli_real_escape_string($conex, $_POST['nombre_estudiante'] ?? '');
$sospecha = mysqli_real_escape_string($conex, $_POST['sospecha'] ?? ''); 
$descripcion_dificultad = mysqli_real_escape_string($conex, $_POST['descripcion_dificultad'] ?? '');


$partes_estudiante = explode(' - ', $nombre_estudiante_completo);
$nombre_solo = trim($partes_estudiante[0] ?? '');
$grado_estudiante = trim($partes_estudiante[1] ?? $nombre_estudiante_completo); 


if (empty($ce_remitente) || empty($nombre_solo) || empty($sospecha) || empty($descripcion_dificultad)) {
    mysqli_close($conex);
    header("Location: $url_error?msg=campos_incompletos");
    exit;
}


$id_condicion_val = null;

$query_condicion = "SELECT id_condicion FROM condicion_dificultad WHERE nombre_condicion = '$sospecha'";
$result_condicion = mysqli_query($conex, $query_condicion);

if ($result_condicion && mysqli_num_rows($result_condicion) > 0) {
    $id_condicion_val = mysqli_fetch_row($result_condicion)[0];
} else {
  
    $query_otro = "SELECT id_condicion FROM condicion_dificultad WHERE nombre_condicion = 'Otro'";
    $result_otro = mysqli_query($conex, $query_otro);
    if ($result_otro && mysqli_num_rows($result_otro) > 0) {
        $id_condicion_val = mysqli_fetch_row($result_otro)[0];
    } else {
        $id_condicion_val = 0; 
        error_log("Condición '$sospecha' no encontrada. Se usará ID 0, lo cual puede fallar.");
    }
}


$centro_id_val = null;


$query_centro = "SELECT centro_id FROM centros_educativos WHERE nombre = '$ce_remitente'";
$result_centro = mysqli_query($conex, $query_centro);

if ($result_centro && mysqli_num_rows($result_centro) > 0) {
    $centro_id_val = mysqli_fetch_row($result_centro)[0];
} else {
 
    $sql_insert_centro = "INSERT INTO centros_educativos (nombre, departamento, municipio) VALUES ('$ce_remitente', 'Sin Datos', 'Sin Datos')";
    if (mysqli_query($conex, $sql_insert_centro)) {
        $centro_id_val = mysqli_insert_id($conex);
    } else {
        error_log("Error al crear Centro Educativo de emergencia: " . mysqli_error($conex));
        $centro_id_val = 0;
    }
}



$sql = "INSERT INTO solicitud_cor (
             centro_educativo, nombre_estudiante, grado_estudiante, id_condicion, descripcion_dificultad, estado_solicitud, fecha_envio
           ) VALUES (
             $centro_id_val, '$nombre_solo', '$grado_estudiante', $id_condicion_val, '$descripcion_dificultad', 'Pendiente', NOW()
           )";

if (mysqli_query($conex, $sql)) {
    
    mysqli_close($conex);
    header("Location: $url_exito");
    exit;
} else {
    
    error_log("Error de inserción en DB (solicitud_cor): " . mysqli_error($conex)); 
    mysqli_close($conex);
    header("Location: $url_error?msg=error_db_remision");
    exit;
}
?>