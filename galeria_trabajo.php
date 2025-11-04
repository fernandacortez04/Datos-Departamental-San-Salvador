<?php
// ====================================================================
// 1. CONEXIÓN Y LÓGICA PHP
// ====================================================================

$conex = mysqli_connect("localhost", "root", "", "parvularia1"); 
if (!$conex) { 
    // Detiene la ejecución si hay un error de conexión
    die("Error de conexión a la base de datos."); 
}

// *** IMPORTANTE: Se selecciona id_foto para la función de eliminación ***
$sql = "SELECT id_foto, titulo, descripcion, nombre_archivo, fecha_subida FROM galeria_trabajo ORDER BY fecha_subida DESC";
$result = mysqli_query($conex, $sql);

// El código HTML y la presentación comienzan aquí
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería - Nuestro Trabajo</title>
    
    <style>
        
        /* --- Estilos Generales --- */
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f9; color: #333; }
        .header { background-color: #004d99; color: white; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
        .top-bar { background-color: #003366; padding: 5px 20px; display: flex; justify-content: flex-end; align-items: center; }
        .btn-alertas { background-color: #ff6600; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 0.8em; }
        .main-nav { display: flex; justify-content: space-between; align-items: center; padding: 10px 20px; }
        .title-area h1 { font-size: 1.5em; margin: 0; font-weight: 500; }
        .title-area h2 { font-size: 1em; margin: 0; font-weight: 300; opacity: 0.9; }
        .main-nav ul { list-style: none; padding: 0; margin: 0; display: flex; gap: 20px; }
        .main-nav ul a { color: white; text-decoration: none; padding: 5px 0; transition: border-bottom 0.3s; }
        .main-nav ul a.active, .main-nav ul a:hover { border-bottom: 2px solid #ff6600; }

        /* --- Estilos de Galería --- */
        .gallery-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .gallery-container h2 {
            color: #004d99;
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #ff6600;
            padding-bottom: 10px;
            font-size: 2em;
        }

        .gallery {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            padding: 0;
        }

        .photo-card {
            width: 100%; 
            max-width: 320px; 
            background-color: #f0f8ff; 
            border: 1px solid #d0e6ff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative; 
        }

        .photo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }

        .photo-card img {
            width: 100%;
            height: 220px; 
            object-fit: cover; 
            display: block;
        }

        .photo-info {
            padding: 15px;
        }

        .photo-info h4 {
            margin-top: 0;
            margin-bottom: 8px;
            color: #004d99;
            font-size: 1.2em;
        }

        .photo-info p {
            font-size: 0.9em;
            color: #555;
            line-height: 1.4;
            margin-bottom: 0;
        }
        
        .footer { background-color: #313538ff; color: white; text-align: center; padding: 15px 20px; font-size: 0.8em; margin-top: 40px; }

        /* --- NUEVOS ESTILOS PARA ELIMINAR Y MENSAJES --- */
        .btn-delete {
            background-color: #dc3545;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 0.8em;
            display: inline-block;
            margin-top: 10px;
            transition: background-color 0.3s;
        }
        .btn-delete:hover {
            background-color: #c82333;
        }
        .status-message { 
            padding: 10px; 
            margin-bottom: 20px; 
            border-radius: 4px; 
            text-align: center;
            font-weight: bold;
        }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }


        @media (max-width: 768px) {
            .main-nav { flex-direction: column; align-items: flex-start; }
            .main-nav ul { padding-top: 10px; flex-wrap: wrap; gap: 10px; }
            .gallery-container { margin: 20px 10px; padding: 10px; }
            .photo-card { max-width: 100%; }
            .photo-card img { height: 180px; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="top-bar">
            <div class="search-and-buttons">
                <a href="convocatorias.php" class="btn-alertas">VER CONVOCATORIAS</a>
                <span class="lang-switch active">ES</span> | <span class="lang-switch">EN</span>
            </div>
        </div>

        <nav class="main-nav">
            <div class="logo-area">
                <div class="title-area">
                    <h1>MINISTERIO DE EDUCACIÓN, CIENCIA Y TECNOLOGÍA</h1>
                    <h2>DATOS DE LA PRIMERA INFANCIA Y PARVULARIA</h2>
                </div>
            </div>
            
            <ul>
                <li><a href="index.php">INICIO</a></li>
                <li><a href="servicios.php">SERVICIOS</a></li> 
                <li><a href="galeria_trabajo.php" class="active">NUESTRO TRABAJO</a></li> 
                 <li><a href="formulario_subida.html">CONVOCATORIAS</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="gallery-container">
            <h2>NUESTRO TRABAJO: Galería de Actividades 📸</h2>
            
            <?php
            // Muestra mensajes de estado (éxito/error de la eliminación)
            if (isset($_GET['delete_status'])) {
                $status = $_GET['delete_status'];
                if ($status === 'success') {
                    echo '<div class="status-message success">✅ ¡Foto eliminada con éxito!</div>';
                } elseif ($status === 'error') {
                    echo '<div class="status-message error">❌ Error: No se pudo eliminar la foto (DB o Archivo).</div>';
                } elseif ($status === 'no_id') {
                    echo '<div class="status-message error">⚠️ Error: ID de foto no especificado.</div>';
                }
            }
            ?>
            
            <div style="text-align: center; margin-bottom: 30px;">
                <a href="subir_foto.php" 
                    style="background-color: #ff6600; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; transition: background-color 0.3s;">
                    ➕ Subir Nueva Foto
                </a>
                <p style="font-size: 0.8em; color: #555; margin-top: 10px;">(Herramienta de administración)</p>
            </div>
            <div class="gallery">
            <?php
            // ====================================================================
            // INICIO DEL BUCLE DE FOTOS (Zona de error corregida)
            // ====================================================================
            
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $image_url = 'fotos_trabajo/' . htmlspecialchars($row['nombre_archivo']);
                    $titulo = htmlspecialchars($row['titulo']);
                    $descripcion = htmlspecialchars($row['descripcion']);
                    $id_foto = $row['id_foto']; 
                    $nombre_archivo = $row['nombre_archivo']; 
                    ?>
                    
                    <div class="photo-card">
                        <img src="<?php echo $image_url; ?>" alt="<?php echo $titulo; ?>">
                        <div class="photo-info">
                            <h4><?php echo $titulo; ?></h4>
                            <p><?php echo $descripcion; ?></p>
                            <p style="font-size: 0.8em; color: #888; margin-top: 10px;">
                                Publicado: <?php echo date("d/m/Y", strtotime($row['fecha_subida'])); ?>
                            </p>
                            <a href="eliminar_foto.php?id=<?php echo $id_foto; ?>&file=<?php echo urlencode($nombre_archivo); ?>" 
                                class="btn-delete"
                                onclick="return confirm('¿Estás seguro de que quieres eliminar esta foto? Esta acción es irreversible.');">
                                🗑️ Eliminar Foto
                            </a>
                        </div>
                    </div>
                    
                    <?php
                }
            } else {
                echo "<p style='text-align: center; width: 100%; padding: 30px;'>Aún no hay fotos en la galería para mostrar.</p>";
            }
            mysqli_close($conex);
            // ====================================================================
            // FIN DEL BUCLE DE FOTOS
            // ====================================================================
            ?>
            </div>
        </section>
    </main>
    
    <footer class="footer">
        <p>&copy; 2025 Proyecto Primera Infancia y Parvularia | Ministerio de Educación El Salvador</p>
    </footer>
</body>
</html>