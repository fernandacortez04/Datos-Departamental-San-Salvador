<?php

include 'conexion.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    

    $nombreSede = mysqli_real_escape_string($conex, $_POST['sede_nombre']);
    $departamento = mysqli_real_escape_string($conex, $_POST['sede_departamento']);
    
    if (!empty($nombreSede)) {
        
        
        $sql = "INSERT INTO sedes_cor (nombre_sede, departamento, fecha_registro) 
                VALUES ('$nombreSede', '$departamento', CURDATE())";
        
       
        if (mysqli_query($conex, $sql)) {
          
            header("Location: servicios.php?status=success_added");
            exit();
        } else {
        
            header("Location: servicios.php?status=error_db");
            exit();
        }
    } else {
        // Datos faltantes
        header("Location: servicios.php?status=error_missing");
        exit();
    }
}


mysqli_close($conex);


header("Location: servicios.php");
exit();
?>