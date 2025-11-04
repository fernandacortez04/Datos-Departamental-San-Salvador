<?php
// =======================================================
// ARCHIVO: convocatorias.php - Muestra las convocatorias
// =======================================================

// 1. Conexión a la Base de Datos
// ======================================
$conex = mysqli_connect("localhost", "root", "", "parvularia1");

if (!$conex) {
    die("Error de conexión a la base de datos.");
}

// Inicializamos un array vacío para guardar los resultados
$convocatorias = [];

// Consulta SQL con el nombre de tabla corregido: 'convocatorias_actividades'
// ======================================
$sql = "SELECT id, tipo, titulo, descripcion, 
               DATE_FORMAT(fecha, '%d/%m/%Y') as fecha_formato_corta, 
               lugar, nombre_centro 
        FROM convocatorias_actividades 
        ORDER BY fecha DESC"; 

// Ejecuta la consulta
$resultado = mysqli_query($conex, $sql);

// Guarda los resultados
if ($resultado && mysqli_num_rows($resultado) > 0) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $convocatorias[] = $fila;
    }
}

mysqli_close($conex);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Convocatorias Publicadas - MINED</title>
    <style>
        /* Estilos de Plantilla */
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f9; color: #333; }
        .header { background-color: #004d99; color: white; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
        .top-bar { background-color: #003366; padding: 5px 20px; display: flex; justify-content: flex-end; align-items: center; }
        .lang-switch { cursor: pointer; font-size: 0.8em; opacity: 0.7; color: white; }
        .main-nav { display: flex; justify-content: space-between; align-items: center; padding: 10px 20px; }
        .title-area h1 { font-size: 1.5em; margin: 0; font-weight: 500; }
        .title-area h2 { font-size: 1em; margin: 0; font-weight: 300; opacity: 0.9; }
        .main-nav ul { list-style: none; padding: 0; margin: 0; display: flex; gap: 20px; }
        .main-nav ul a { color: white; text-decoration: none; padding: 5px 0; transition: border-bottom 0.3s; }
        .main-nav ul a.active, .main-nav ul a:hover { border-bottom: 2px solid #ff6600; }
        .footer { background-color: #313538ff; color: white; text-align: center; padding: 20px 20px; font-size: 0.9em; margin-top: 30px; }
        
        /* Estilos Específicos */
        .convocatorias-section { padding: 40px 20px; max-width: 1200px; margin: 30px auto; background-color: #fff; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05); border-radius: 8px; }
        .section-title { color: #004d99; text-align: center; margin-bottom: 25px; border-bottom: 3px solid #ff6600; padding-bottom: 10px; }
        
        /* Tabla */
        .convocatorias-table { width: 100%; border-collapse: collapse; margin-top: 20px; display: table; }
        .convocatorias-table th, .convocatorias-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        .convocatorias-table th { background-color: #004d99; color: white; font-weight: 600; text-transform: uppercase; }
        .convocatorias-table tr:hover { background-color: #f0f8ff; }
        .btn-detalle { background-color: #ff6600; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; border: none; cursor: pointer; transition: background-color 0.3s; }

        /* Tags */
        .tag-convocatoria { background-color: #ffcc00; padding: 4px 8px; border-radius: 3px; font-size: 0.85em; font-weight: bold; }
        .tag-actividad { background-color: #008000; color: white; padding: 4px 8px; border-radius: 3px; font-size: 0.85em; font-weight: bold; }

        /* Cards (Móvil) */
        .convocatoria-card-list { display: none; }
        .convocatoria-card { border-left: 5px solid #004d99; border-radius: 6px; padding: 15px; margin-bottom: 15px; background-color: #f9f9f9; }

        /* Modal */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.6); }
        .modal-content { background-color: #fff; margin: 10% auto; padding: 30px; border: 1px solid #888; width: 80%; max-width: 600px; border-radius: 8px; position: relative; }
        .modal-content h3 { color: #004d99; border-bottom: 2px solid #ff6600; padding-bottom: 10px; margin-top: 0; }
        .modal-content p { line-height: 1.6; white-space: pre-wrap; }
        .close-btn { color: #aaa; float: right; font-size: 28px; font-weight: bold; }

        /* Responsive */
        @media (max-width: 768px) {
            .convocatorias-table { display: none; }
            .convocatoria-card-list { display: block; }
            .convocatorias-section { padding: 20px 10px; margin: 20px auto; }
            .modal-content { width: 95%; margin: 5% auto; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="top-bar">
            <div class="search-and-buttons">
                <span class="lang-switch active">ES</span> | <span class="lang-switch">EN</span>
            </div>
        </div>
        <nav class="main-nav">
            <div class="logo-area">
                <div class="title-area">
                    <h1>INFORMACION DE PRIMERA INFANCIA E INCLUSION</h1>
                    <h2>DIRECCIÓN DEPARTAMENTAL DE EDUCACIÓN DE SAN SALVADOR.</h2>
                </div>
            </div>
            <ul>
                <li><a href="index.php">INICIO</a></li>
                <li><a href="servicios.php">SERVICIOS</a></li>
                <li><a href="formulario_subida.html" class="active">CONVOCATORIAS</a></li> 
               
            </ul>
        </nav>
    </header>

    <main>
        <section class="convocatorias-section">
            <h2 class="section-title">📢 Convocatorias y Actividades Recientes</h2>
            
            <?php if (empty($convocatorias)): ?>
                <p style="text-align: center; padding: 30px; border: 1px dashed #ccc;">
                    No hay convocatorias o actividades publicadas en este momento.
                </p>
            <?php else: ?>
                
                <table class="convocatorias-table">
                    <thead>
                        <tr>
                            <th>Tipo</th>
                            <th>Título</th>
                            <th>Centro Emisor</th>
                            <th>Fecha</th>
                            <th>Lugar/Enlace</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($convocatorias as $conv): 
                            $tipo_db = strtolower(htmlspecialchars($conv['tipo']));
                            $tag_class = ($tipo_db == 'convocatoria') ? 'tag-convocatoria' : 'tag-actividad';
                            $tag_texto = ($tipo_db == 'convocatoria') ? 'CONVOCATORIA' : 'ACTIVIDAD';
                        ?>
                        <tr>
                            <td><span class="<?php echo $tag_class; ?>"><?php echo $tag_texto; ?></span></td>
                            <td><?php echo htmlspecialchars($conv['titulo']); ?></td>
                            <td><?php echo htmlspecialchars($conv['nombre_centro']); ?></td>
                            <td><?php echo $conv['fecha_formato_corta']; ?></td>
                            <td><?php echo htmlspecialchars($conv['lugar']); ?></td>
                            <td>
                                <button class="btn-detalle" onclick="mostrarDetalle(<?php echo $conv['id']; ?>)">Ver Detalle</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="convocatoria-card-list">
                    <?php foreach ($convocatorias as $conv): 
                        $tipo_db = strtolower(htmlspecialchars($conv['tipo']));
                        $tag_class = ($tipo_db == 'convocatoria') ? 'tag-convocatoria' : 'tag-actividad';
                        $tag_texto = ($tipo_db == 'convocatoria') ? 'CONVOCATORIA' : 'ACTIVIDAD';
                    ?>
                    <div class="convocatoria-card" id="card-<?php echo $conv['id']; ?>">
                        <div class="card-header">
                            <p class="card-title"><?php echo htmlspecialchars($conv['titulo']); ?></p>
                            <span class="<?php echo $tag_class; ?>"><?php echo $tag_texto; ?></span>
                        </div>
                        <p class="card-info">📅 **Fecha:** <?php echo $conv['fecha_formato_corta']; ?></p>
                        <p class="card-info">📍 **Lugar:** <?php echo htmlspecialchars($conv['lugar']); ?></p>
                        <p class="card-info">🏫 **Emisor:** <?php echo htmlspecialchars($conv['nombre_centro']); ?></p>
                        <button class="btn-detalle" style="width: 100%; margin-top: 10px;" onclick="mostrarDetalle(<?php echo $conv['id']; ?>)">Ver Detalle</button>
                    </div>
                    <?php endforeach; ?>
                </div>

            <?php endif; ?>

        </section>
    </main>

    <div id="detalleModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="cerrarModal()">&times;</span>
            <h3 id="modal-titulo"></h3>
            <p><strong>Tipo:</strong> <span id="modal-tipo"></span></p>
            <p><strong>Centro Emisor:</strong> <span id="modal-centro"></span></p>
            <p><strong>Fecha:</strong> <span id="modal-fecha"></span></p>
            <p><strong>Lugar/Enlace:</strong> <span id="modal-lugar"></span></p>
            <hr>
            <h4>Descripción y Agenda:</h4>
            <p id="modal-descripcion"></p>
        </div>
    </div>
    
    <footer class="footer">
        <p>&copy; 2025 Proyecto Primera Infancia y Parvularia | Ministerio de Educación El Salvador</p>
    </footer>

    <script>
        // Lógica JS para mostrar y ocultar el modal
        const convocatorias = <?php echo json_encode($convocatorias); ?>;
        const modal = document.getElementById('detalleModal');

        function mostrarDetalle(id) {
            const convocatoria = convocatorias.find(item => item.id == id);

            if (convocatoria) {
                // Rellenar el modal con los datos
                document.getElementById('modal-titulo').innerText = convocatoria.titulo;
                document.getElementById('modal-tipo').innerText = (convocatoria.tipo).toUpperCase();
                document.getElementById('modal-centro').innerText = convocatoria.nombre_centro;
                document.getElementById('modal-fecha').innerText = convocatoria.fecha_formato_corta;
                document.getElementById('modal-lugar').innerText = convocatoria.lugar;
                document.getElementById('modal-descripcion').innerText = convocatoria.descripcion;
                
                // Mostrar el modal
                modal.style.display = 'block';
            }
        }

        function cerrarModal() {
            modal.style.display = 'none';
        }

        // Cerrar el modal al hacer click fuera de él
        window.onclick = function(event) {
            if (event.target == modal) {
                cerrarModal();
            }
        }
    </script>
</body>
</html>