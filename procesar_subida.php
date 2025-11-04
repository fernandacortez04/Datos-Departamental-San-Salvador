<?php
// =================================================================
// ARCHIVO: procesar_subida.php - Lógica de inserción del formulario
// =================================================================

// Configuración de redirección
$url_exito = 'exito_subida.html'; 
$url_error = 'error_reporte.html'; 

// 1. Conexión a la Base de Datos
// ======================================
$conex = mysqli_connect("localhost", "root", "", "parvularia1");

if (!$conex) {
    error_log("Error de conexión a la base de datos: " . mysqli_connect_error());
    header("Location: $url_error?msg=error_conexion");
    die("Error de conexión a la base de datos.");
}

// 2. Validación de Método
// ======================================
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    mysqli_close($conex);
    header("Location: $url_error?msg=metodo_invalido");
    exit;
}

// 3. Obtención y Sanitización de Datos
// ======================================
$tipo_publicacion = mysqli_real_escape_string($conex, $_POST['tipo_publicacion'] ?? ''); 
$titulo = mysqli_real_escape_string($conex, $_POST['titulo'] ?? '');
$fecha_hora = mysqli_real_escape_string($conex, $_POST['fecha'] ?? ''); 
$lugar = mysqli_real_escape_string($conex, $_POST['lugar'] ?? '');
$centro_nombre = mysqli_real_escape_string($conex, $_POST['centro_educativo'] ?? '');
$descripcion = mysqli_real_escape_string($conex, $_POST['descripcion'] ?? '');

// 4. Validación de Campos Obligatorios
// ======================================
if (empty($tipo_publicacion) || empty($titulo) || empty($fecha_hora) || empty($lugar) || empty($centro_nombre) || empty($descripcion)) {
    mysqli_close($conex);
    header("Location: $url_error?msg=campos_incompletos");
    exit;
}

// 5. Lógica de Búsqueda/Inserción de Centro (Para obtener centro_id)
// ====================================================
$centro_id_val = null;
$query_centro = "SELECT centro_id FROM centros_educativos WHERE nombre = '$centro_nombre'";
$result_centro = mysqli_query($conex, $query_centro);

if ($result_centro && mysqli_num_rows($result_centro) > 0) {
    $centro_id_val = mysqli_fetch_row($result_centro)[0];
} else {
    // Si no lo encuentra, lo inserta
    $sql_insert_centro = "INSERT INTO centros_educativos (nombre) VALUES ('$centro_nombre')";
    if (mysqli_query($conex, $sql_insert_centro)) {
        $centro_id_val = mysqli_insert_id($conex);
    } else {
        error_log("Error al crear Centro Educativo: " . mysqli_error($conex));
        mysqli_close($conex);
        header("Location: $url_error?msg=error_centro_db");
        exit;
    }
}

// 6. Inserción Final en la Tabla de Convocatorias
// **ATENCIÓN:** Se usa la tabla 'convocatorias_actividades'
// ==============================================================
$sql = "INSERT INTO convocatorias_actividades (
             tipo, titulo, descripcion, fecha, lugar, centro_id, nombre_centro, fecha_creacion
           ) VALUES (
             '$tipo_publicacion', '$titulo', '$descripcion', '$fecha_hora', '$lugar', $centro_id_val, '$centro_nombre', NOW()
           )";


if (mysqli_query($conex, $sql)) {
    // Éxito: Redirigir y salir
    mysqli_close($conex);
    header("Location: $url_exito");
    exit;
} else {
    // Error: Registrar, cerrar y redirigir
    error_log("Error de inserción en DB (convocatorias_actividades): " . mysqli_error($conex)); 
    mysqli_close($conex);
    header("Location: $url_error?msg=error_db");
    exit;
}
?>