<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Foto a Galería</title>
    
    <style>
    
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f9; color: #333; }
        .header { background-color: #004d99; color: white; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
        .top-bar { background-color: #003366; padding: 5px 20px; display: flex; justify-content: flex-end; align-items: center; }
        .search-and-buttons { display: flex; align-items: center; gap: 15px; }
        .btn-alertas { background-color: #ff6600; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 0.8em; transition: background-color 0.3s; }
        .main-nav { display: flex; justify-content: space-between; align-items: center; padding: 10px 20px; }
        .title-area h1 { font-size: 1.5em; margin: 0; font-weight: 500; }
        .title-area h2 { font-size: 1em; margin: 0; font-weight: 300; opacity: 0.9; }
        .main-nav ul { list-style: none; padding: 0; margin: 0; display: flex; gap: 20px; }
        .main-nav ul a { color: white; text-decoration: none; padding: 5px 0; transition: border-bottom 0.3s; }
        .main-nav ul a.active, .main-nav ul a:hover { border-bottom: 2px solid #ff6600; }
        
     
        .form-container {
            max-width: 500px;
            margin: 40px auto;
            padding: 30px;
            background-color: #fff;
            border: 1px solid #004d99;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .form-container h3 {
            color: #004d99;
            border-bottom: 2px solid #ff6600;
            padding-bottom: 5px;
            margin-top: 0;
            text-align: center;
        }
        .form-container form {
            display: grid;
            gap: 15px;
        }
        .form-container label {
            font-weight: bold;
            color: #004d99;
            margin-top: 10px;
        }
        .form-container input[type="text"],
        .form-container textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-container input[type="file"] {
             padding: 10px 0;
        }
        .form-container button[type="submit"] {
            background-color: #ff6600;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px;
        }
        .form-container button[type="submit"]:hover {
            background-color: #cc5200;
        }
        .footer { background-color: #313538ff; color: white; text-align: center; padding: 15px 20px; font-size: 0.8em; margin-top: 40px; }

        /* Mensajes de Estado */
        .status-message { 
            padding: 10px; 
            margin-bottom: 20px; 
            border-radius: 4px; 
            text-align: center;
            font-weight: bold;
        }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <header class="header">
        <nav class="main-nav">
            <div class="logo-area">
                <div class="title-area">
                    <h1>MINISTERIO DE EDUCACIÓN, CIENCIA Y TECNOLOGÍA</h1>
                    <h2>Herramienta de Administración de Galería</h2>
                </div>
            </div>
            <ul>
                 
                <li><a href="#" class="active">INICIO</a></li>
                <li><a href="servicios.php">SERVICIOS</a></li> 
                <li><a href="galeria_trabajo.php">NUESTRO TRABAJO</a></li>
              
               
            </ul>
        </nav>
    </header>

    <main>
        <div class="form-container">
            <h3>Subir Nueva Foto a Galería 🚀</h3>

            <?php
           
            if (isset($_GET['status'])) {
                $status = $_GET['status'];
                if ($status === 'success') {
                    echo '<div class="status-message success">¡Foto subida y publicada con éxito!</div>';
                } elseif ($status === 'db_error' || $status === 'upload_error') {
                    echo '<div class="status-message error">⚠️ Error: Hubo un fallo al subir o registrar la foto. Revisa los permisos de la carpeta `fotos_trabajo/`.</div>';
                } elseif ($status === 'no_file') {
                     echo '<div class="status-message error">⚠️ Error: No se seleccionó ningún archivo de imagen.</div>';
                }
            }
            ?>
            
            <form action="procesar_subida_foto.php" method="POST" enctype="multipart/form-data">
                
                <label for="titulo">Título de la Foto (Máx. 255 caracteres):</label>
                <input type="text" id="titulo" name="titulo" required placeholder="Ej: Clase de Parvularia 5 años">

                <label for="descripcion">Descripción Breve (opcional):</label>
                <textarea id="descripcion" name="descripcion" rows="3" placeholder="Detalles de la actividad, fecha o centro educativo."></textarea>
                
                <label for="archivo_foto">Seleccionar Archivo de Imagen:</label>
                <input type="file" id="archivo_foto" name="archivo_foto" accept="image/jpeg, image/png" required>
                
                <button type="submit">Subir y Publicar</button>
            </form>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2025 Proyecto Primera Infancia y Parvularia | Ministerio de Educación El Salvador</p>
    </footer>
</body>
</html>