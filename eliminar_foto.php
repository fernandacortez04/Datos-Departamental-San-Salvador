<?php
// Configuración de conexión (Asegúrate de que sea la correcta)
$conex = mysqli_connect("localhost", "root", "", "parvularia1"); 
if (!$conex) { 
    // Loguear el error de conexión en lugar de solo morir
    error_log("Error de conexión a la base de datos para eliminar: " . mysqli_connect_error());
    header("Location: galeria_trabajo.php?delete_status=error");
    exit; 
}

// 1. Verificar parámetros
if (!isset($_GET['id']) || !isset($_GET['file']) || empty($_GET['id']) || empty($_GET['file'])) {
    mysqli_close($conex);
    header("Location: galeria_trabajo.php?delete_status=no_id");
    exit;
}

$id_foto = mysqli_real_escape_string($conex, $_GET['id']);
$nombre_archivo = basename($_GET['file']); // Usamos basename() como medida de seguridad

$upload_dir = 'fotos_trabajo/';
$ruta_archivo = $upload_dir . $nombre_archivo;

$eliminacion_exitosa = false;

// 2. Eliminar el registro de la base de datos
$sql_delete_db = "DELETE FROM galeria_trabajo WHERE id_foto = '$id_foto'";

if (mysqli_query($conex, $sql_delete_db)) {
    // 3. Eliminar el archivo físico (si el registro de la DB se eliminó)
    
    // Verificamos si el archivo existe y es legible antes de intentar eliminarlo
    if (file_exists($ruta_archivo)) {
        if (unlink($ruta_archivo)) {
            // Éxito al eliminar DB y archivo
            $eliminacion_exitosa = true;
        } else {
            // Error al eliminar archivo, pero se borró de la DB (se loguea y continúa)
            error_log("Error: No se pudo eliminar el archivo físico: " . $ruta_archivo);
        }
    } else {
        // El archivo no existe, pero se borró de la DB (se considera éxito parcial/completo)
        error_log("Advertencia: El archivo físico no se encontró, solo se eliminó el registro de la DB: " . $ruta_archivo);
        $eliminacion_exitosa = true;
    }
} else {
    // Error al eliminar de la DB
    error_log("Error DB al eliminar foto: " . mysqli_error($conex));
    $eliminacion_exitosa = false;
}

mysqli_close($conex);

// 4. Redirigir con mensaje de estado
if ($eliminacion_exitosa) {
    header("Location: galeria_trabajo.php?delete_status=success");
} else {
    header("Location: galeria_trabajo.php?delete_status=error");
}
exit;
?>