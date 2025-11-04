<?php

$conex = mysqli_connect("localhost", "root", "", "parvularia1"); 
if (!$conex) { 

    header("Location: subir_foto.php?status=db_error");
    exit; 
}

$upload_dir = 'fotos_trabajo/'; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    
    $titulo = mysqli_real_escape_string($conex, $_POST['titulo'] ?? '');
    $descripcion = mysqli_real_escape_string($conex, $_POST['descripcion'] ?? '');

 
    if (isset($_FILES['archivo_foto']) && $_FILES['archivo_foto']['error'] === UPLOAD_ERR_OK) {
        
        $archivo_temporal = $_FILES['archivo_foto']['tmp_name'];
        $nombre_original = basename($_FILES['archivo_foto']['name']);
        
       
        $extension = pathinfo($nombre_original, PATHINFO_EXTENSION);
        $nombre_unico = time() . '_' . uniqid() . '.' . $extension; 
        
       
        $ruta_destino = $upload_dir . $nombre_unico;

       
        if (move_uploaded_file($archivo_temporal, $ruta_destino)) {
            
          
            
$sql = "INSERT INTO galeria_trabajo (titulo, descripcion, nombre_archivo, fecha_subida) 
        VALUES ('$titulo', '$descripcion', '$nombre_unico', NOW())"; 
            
            if (mysqli_query($conex, $sql)) {
               
                mysqli_close($conex);
                header("Location: subir_foto.php?status=success");
                exit;
            } else {
                
                error_log("Error DB al registrar foto: " . mysqli_error($conex));
                mysqli_close($conex);
                header("Location: subir_foto.php?status=db_error");
                exit;
            }

        } else {
            
            error_log("Error al mover archivo: " . $nombre_original . " a " . $ruta_destino);
            header("Location: subir_foto.php?status=upload_error");
            exit;
        }
    } else {
   
        header("Location: subir_foto.php?status=no_file");
        exit;
    }
} else {
   
    header("Location: subir_foto.php");
    exit;
}
?>