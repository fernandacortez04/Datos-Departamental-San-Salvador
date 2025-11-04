<?php
// =======================================================
// 1. LÓGICA PHP PARA CONEXIÓN Y CARGA DE DATOS DESDE LA DB
// =======================================================

// *** ¡IMPORTANTE! Se corrige para usar 'conexion.php' ***
include 'conexion.php'; 

// Inicializamos un array vacío para guardar los resultados
$sedes_cor = [];

// Consulta SQL para obtener todas las sedes ordenadas por nombre
// NOTA: Se asume que la tabla sedes_cor tiene una columna 'id_sede'
$sql = "SELECT id_sede, nombre_sede FROM sedes_cor ORDER BY nombre_sede ASC"; 

// Ejecuta la consulta
// La variable $conex debe existir desde 'conexion.php'
$resultado = mysqli_query($conex, $sql);

// Verifica si hay resultados y los guarda en el array $sedes_cor
if ($resultado && mysqli_num_rows($resultado) > 0) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $sedes_cor[] = $fila;
    }
}
// mysqli_close($conex); // Opcional: puedes cerrarla aquí si no la vas a usar más.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios - Ministerio de Educación</title>
    <style>
        /* CSS General de la Plantilla (Mantengo tus estilos originales) */
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f9; color: #333; }
        .header { background-color: #004d99; color: white; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
        .top-bar { background-color: #003366; padding: 5px 20px; display: flex; justify-content: flex-end; align-items: center; }
        .search-and-buttons { display: flex; align-items: center; gap: 15px; }
        .btn-alertas { background-color: #ff6600; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 0.8em; transition: background-color 0.3s; }
        .btn-alertas:hover { background-color: #cc5200; }
        .lang-switch { cursor: pointer; font-size: 0.8em; opacity: 0.7; }
        .lang-switch.active { opacity: 1; font-weight: bold; }
        .main-nav { display: flex; justify-content: space-between; align-items: center; padding: 10px 20px; }
        .title-area h1 { font-size: 1.5em; margin: 0; font-weight: 500; }
        .title-area h2 { font-size: 1em; margin: 0; font-weight: 300; opacity: 0.9; }
        .main-nav ul { list-style: none; padding: 0; margin: 0; display: flex; gap: 20px; }
        .main-nav ul a { color: white; text-decoration: none; padding: 5px 0; transition: border-bottom 0.3s; }
        .main-nav ul a.active, .main-nav ul a:hover { border-bottom: 2px solid #ff6600; }

        /* Estilos Específicos de Servicios */
        .servicios-list { max-width: 800px; margin: 40px auto; padding: 20px; background-color: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .servicios-list h2 { color: #004d99; text-align: center; margin-bottom: 30px; border-bottom: 2px solid #ff6600; padding-bottom: 10px; }
        .servicio-link { display: block; background-color: #f0f0f0; color: #333; padding: 15px; margin-bottom: 10px; text-decoration: none; border-radius: 5px; transition: background-color 0.3s, color 0.3s; font-weight: 600; border-left: 5px solid #004d99; }
        .servicio-link:hover { background-color: #004d99; color: white; border-left-color: #ff6600; }

        /* Estilos del Detalle del Servicio (COR) */
        .servicio-detail { margin-top: 30px; padding: 25px; background-color: #d0e6ff; border-radius: 8px; border: 1px solid #004d99; }
        .servicio-detail h3 { color: #004d99; border-bottom: 2px solid #ff6600; padding-bottom: 5px; margin-top: 0; font-size: 1.4em; }
        .servicio-detail h4 { color: #003366; margin-top: 20px; margin-bottom: 10px; font-size: 1.1em; }
        .servicio-detail p { font-size: 1em; line-height: 1.6; margin-bottom: 15px; }
        .office-list { list-style: none; padding-left: 0; margin-bottom: 20px; }
        /* El fondo del li es el SVG para el pin de mapa */
        .office-list li { 
            padding-left: 30px; 
            margin-bottom: 8px; 
            font-weight: 500; 
            color: #003366; 
            background: url('data:image/svg+xml;charset=UTF-8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23ff6600"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 7 12 7s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>') no-repeat left center; 
            background-size: 20px;
            /* Flex para alinear el texto y los botones */
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Estilos para el Formulario de Remisión (Original) */
        .remission-form-container { margin-top: 30px; padding: 20px; background-color: #f9f9f9; border: 1px solid #ddd; border-radius: 6px; }
        .remission-form-container form { display: grid; gap: 15px; }
        .remission-form-container label { display: block; margin-bottom: 5px; font-weight: 600; color: #004d99; }
        .remission-form-container input[type="text"], .remission-form-container textarea, .remission-form-container select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-submit-form { background-color: #ff6600; color: white; padding: 10px 20px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; transition: background-color 0.3s; }
        .btn-submit-form:hover { background-color: #cc5200; }
        
        /* Estilos para Recursos Descargables (Nuevo) */
        .resources-section { margin-top: 30px; padding: 20px; background-color: #fff; border-radius: 8px; border: 1px solid #004d99; }
        .resource-card { display: flex; justify-content: space-between; align-items: center; padding: 12px; margin-bottom: 10px; background-color: #f0f8ff; border-left: 4px solid #ff6600; border-radius: 4px; }
        .resource-card span { font-weight: 500; color: #333; }
        .btn-download { background-color: #004d99; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 0.9em; transition: background-color 0.3s; }
        .btn-download:hover { background-color: #003366; }
        
        /* ESTILOS PARA ADMINISTRACIÓN (Añadir Sede) */
        .btn-add-sede { background-color: #008000; color: white; padding: 8px 15px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; margin-top: 15px; display: inline-block; transition: background-color 0.3s; }
        .btn-add-sede:hover { background-color: #006400; }
        .add-sede-form-container { margin-top: 20px; padding: 20px; background-color: #e6ffe6; border: 1px dashed #008000; border-radius: 6px; }
        .add-sede-form-container h4 { color: #008000; border-bottom: 2px solid #ff6600; padding-bottom: 5px; font-size: 1.2em; }
        .add-sede-form-container form { display: grid; gap: 10px; }
        .add-sede-form-container input[type="text"] { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-cancel-form { background-color: #aaa; color: white; padding: 10px 20px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; transition: background-color 0.3s; margin-left: 10px; }
        .btn-cancel-form:hover { background-color: #888; }

        /* --- NUEVOS ESTILOS PARA BOTONES DE ACCIÓN EN LISTA --- */
        .action-buttons {
            display: flex;
            gap: 5px;
            font-size: 0.7em;
        }
        .btn-edit-sede {
            background-color: #007bff; /* Azul */
            color: white;
            padding: 5px 8px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        .btn-delete-sede {
            background-color: #dc3545; /* Rojo */
            color: white;
            padding: 5px 8px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        .btn-edit-sede:hover { background-color: #0056b3; }
        .btn-delete-sede:hover { background-color: #c82333; }

        /* --- NUEVO ESTILO PARA BOTÓN DE IMPRIMIR --- */
        .btn-print-form {
            background-color: #6c757d; /* Gris */
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 15px; /* Separación del botón de enviar */
        }
        .btn-print-form:hover { background-color: #5a6268; }

        /* Footer Styles */
        .footer { background-color: #313538ff; color: white; text-align: center; padding: 15px 20px; font-size: 0.8em; margin-top: 20px; }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .main-nav { flex-direction: column; align-items: flex-start; }
            .main-nav ul { padding-top: 10px; flex-wrap: wrap; gap: 10px; }
            .resource-card { flex-direction: column; align-items: flex-start; gap: 10px; }
            .office-list li { flex-direction: column; align-items: flex-start; gap: 5px; }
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
                <li><a href="#" class="active">SERVICIOS</a></li> 
                <li><a href="galeria_trabajo.php">NUESTRO TRABAJO</a></li>
                 <li><a href="formulario_subida.html">CONVOCATORIAS</a></li>
                
            </ul>
        </nav>
    </header>

    <main>
        <section class="servicios-list">
            <h2>Nuestros Servicios</h2>
            
            <a href="#" class="servicio-link active">Servicio: CENTRO DE ORIENTACIÓN Y RECURSOS (COR)</a>
            <div class="servicio-detail">
                <h3>CENTRO DE ORIENTACIÓN Y RECURSOS (COR) - SAN SALVADOR 🧠</h3>
                <p>El COR tiene como misión evaluar y determinar las dificultades neurológicas o de aprendizaje que afectan el rendimiento académico de los niños. Los resultados obtenidos son remitidos a los directores escolares para que los docentes de aula puedan aplicar las **adecuaciones curriculares** necesarias, asegurando así que el estudiante permanezca en su grado y reciba los contenidos según su condición.</p>
                
                <h4>Oficinas de Atención (Sedes del COR)</h4>
                <p>El COR de San Salvador tiene sus oficinas de atención dentro de las siguientes instituciones educativas. Por favor, contacte a su centro educativo para coordinar una remisión.</p>
                
                <ul class="office-list">
                    <li><span>C.E. Modesto Barrios</span></li>
                    <li><span>C.E. Vicente Acosta</span></li>
                    <li><span>Escuela de Educación Especial de San Jacinto</span></li>
                    <li><span>Complejo Educativo Rep. Oriental del Uruguay</span></li>
                    <li><span>C.E. República de Dinamarca</span></li>
                    <li><span>Escuela de Educación Especial de Mejicanos</span></li>
                    
                    <?php 
                    
                    foreach ($sedes_cor as $sede): 
                        $nombre_sede = htmlspecialchars($sede['nombre_sede']);
                        $id_sede = htmlspecialchars($sede['id_sede']); 
                    ?>
                        <li id="sede-<?php echo $id_sede; ?>">
                            <span><?php echo $nombre_sede; ?></span>
                            <div class="action-buttons">
                                <button class="btn-edit-sede" onclick="simularEdicionSede(<?php echo $id_sede; ?>, '<?php echo $nombre_sede; ?>')">
                                    ⚙️ Editar
                                </button>
                                <button class="btn-delete-sede" onclick="simularEliminacionSede(<?php echo $id_sede; ?>, '<?php echo $nombre_sede; ?>')">
                                    🗑️ Eliminar
                                </button>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <button class="btn-add-sede" onclick="document.getElementById('add-sede-form').style.display='grid'">
                    <span style="font-size: 1.2em; vertical-align: middle;">+</span> Añadir Nueva Sede COR (Admin) 🛠️
                </button>

                <div class="add-sede-form-container" id="add-sede-form" style="display: none;">
                    <h4>Agregar Nueva Sede COR</h4>
                    <form action="procesar_nueva_sede.php" method="POST">
                        <label for="sede_nombre">Nombre del Centro Educativo:</label>
                        <input type="text" id="sede_nombre" name="sede_nombre" required placeholder="Ej: C.E. Nueva Sede Departamental">
                        
                        <label for="sede_departamento">Departamento/Zona:</label>
                        <input type="text" id="sede_departamento" name="sede_departamento" placeholder="Ej: Santa Ana, Morazán, etc.">
                        
                        <div>
                            <button type="submit" class="btn-submit-form">Guardar Nueva Sede</button>
                            <button type="button" class="btn-cancel-form" onclick="document.getElementById('add-sede-form').style.display='none'">Cancelar</button>
                        </div>
                    </form>
                </div>
                
                <div class="remission-form-container">
                    <h4>Solicitar Remisión a Evaluación COR (Sólo para Centros Educativos) 📝</h4>
                    <p style="font-size: 0.9em; color: #555;">Este formulario permite iniciar el proceso de evaluación para un estudiante. Por favor, asegúrese de adjuntar todos los documentos requeridos antes de la visita.</p>
                    
                    <form action="procesar_remision.php" method="POST" id="remision-form">
                        <label for="ce_remitente">Centro Educativo Remitente:</label>
                        <input type="text" id="ce_remitente" name="ce_remitente" required placeholder="Nombre completo del C.E.">
                        
                        <label for="nombre_estudiante">Nombre y Grado del Estudiante:</label>
                        <input type="text" id="nombre_estudiante" name="nombre_estudiante" required placeholder="Ej: Juan Pérez - Parvularia 5 años">

                        <label for="sede_cor">Sede del COR a Remitir:</label>
                        <select id="sede_cor" name="sede_cor" required>
                            <option value="">Seleccione la sede de atención</option>
                            <?php 
                            
                            $sedes_estaticas = ['C.E. Modesto Barrios', 'C.E. Vicente Acosta', 'Escuela de Educación Especial de San Jacinto', 'Complejo Educativo Rep. Oriental del Uruguay', 'C.E. República de Dinamarca', 'Escuela de Educación Especial de Mejicanos'];
                            foreach ($sedes_estaticas as $estatica): ?>
                                <option value="<?php echo htmlspecialchars($estatica); ?>"><?php echo htmlspecialchars($estatica); ?></option>
                            <?php endforeach; ?>

                            <?php
                            foreach ($sedes_cor as $sede): 
                                $nombre = htmlspecialchars($sede['nombre_sede']);
                            ?>
                                <option value="<?php echo $nombre; ?>"><?php echo $nombre; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label for="sospecha">Condición/Dificultad Sospechada:</label>
                        <select id="sospecha" name="sospecha" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Lenguaje">Dificultad de Lenguaje</option>
                            <option value="Atencion">Déficit de Atención</option>
                            <option value="Comportamiento">Retraso/Dificultad en Comportamiento</option>
                            <option value="Otro">Otra (Especificar en descripción)</option>
                        </select>
                        
                        <label for="descripcion_dificultad">Descripción Breve de la Dificultad (Observación Docente):</label>
                        <textarea id="descripcion_dificultad" name="descripcion_dificultad" rows="4" required></textarea>
                        
                        <div>
                            <button type="submit" class="btn-submit-form">Enviar Solicitud de Remisión</button>
                            <button type="button" class="btn-print-form" onclick="imprimirRemision()">🖨️ Imprimir Solicitud</button>
                        </div>
                    </form>
                </div>
                
                <div class="resources-section">
                    <h4>Material de Apoyo y Recursos Descargables 📘</h4>
                    <p style="font-size: 0.9em; color: #555;">Recursos útiles para docentes y familias en la atención a la diversidad educativa.</p>
                    <div class="resource-card">
                        <span>FUNCIONAMIENTO DE LOS COR (Presentación PPTX)</span>
                        <a href="FUNCIONAMIENTO DE LOS COR.pptx" class="btn-download" download>Descargar</a>
                    </div> 
                </div>

            </div>
        </section>
    </main>
    
    <footer class="footer">
        <p>&copy; 2025 Proyecto Primera Infancia y Parvularia | Ministerio de Educación El Salvador</p>
    </footer>

    <script>
   
        function simularEdicionSede(id, nombre) {
            
            alert('⚙️ Modo Edición: Se simula la edición para la Sede ID: ' + id + ' (' + nombre + ')\n\nEn un sistema real, aquí se abriría un formulario modal para modificar los datos en la base de datos.');
            // Aquí podrías agregar un código que muestre el formulario de agregar sede pre-llenado.
        }

        /**
         * Simula la acción de eliminación.
         */
        function simularEliminacionSede(id, nombre) {
            if (confirm('⚠️ ¿Estás seguro de que quieres eliminar la sede ' + nombre + ' (ID: ' + id + ')? Esta acción es irreversible.')) {
                // En un sistema real, esto enviaría una petición DELETE/GET a un archivo PHP.
                alert('🗑️ Eliminación simulada: Se eliminaría la Sede ID: ' + id + ' de la base de datos y de la lista visible.');
                
                // Opcional: Eliminar visualmente el elemento de la lista sin recargar
                const li = document.getElementById('sede-' + id);
                if (li) {
                    li.style.display = 'none'; // Solo la oculta
                }
            }
        }

        /**
         * Imprime el contenido del formulario de remisión.
         */
        function imprimirRemision() {
            // Selecciona el contenedor que tiene el título y el formulario
            const content = document.querySelector('.remission-form-container');
            if (!content) return;

            // Abre una nueva ventana
            const printWindow = window.open('', '', 'height=600,width=800');
            
            // Crea el contenido HTML para la impresión
            printWindow.document.write('<html><head><title>Imprimir Solicitud de Remisión</title>');
            // Copia los estilos de impresión (puedes necesitar estilos más específicos)
            printWindow.document.write('<style>body { font-family: Arial, sans-serif; padding: 20px; } h4 { color: #004d99; border-bottom: 2px solid #ff6600; padding-bottom: 5px; } .data-label { font-weight: bold; margin-top: 10px; display: block; } .data-value { margin-bottom: 15px; border-bottom: 1px dashed #ccc; padding-bottom: 5px; } @media print { .btn-submit-form, .btn-print-form { display: none; } }</style>');
            printWindow.document.write('</head><body>');
            
            // Título
            printWindow.document.write('<h4>' + content.querySelector('h4').innerText + '</h4>');
            
            // Recorre los campos del formulario y extrae los datos
            const form = document.getElementById('remision-form');
            if (form) {
                Array.from(form.elements).forEach(element => {
                    let label = element.previousElementSibling;
                    let labelText = label && label.tagName === 'LABEL' ? label.innerText : element.placeholder || element.name;

                    if (element.type !== 'submit' && element.type !== 'button' && element.value && labelText) {
                        printWindow.document.write('<span class="data-label">' + labelText + '</span>');
                        printWindow.document.write('<span class="data-value">' + element.value + '</span>');
                    }
                });
            }

            printWindow.document.write('<p style="margin-top: 40px; text-align: center;">______________________________</p>');
            printWindow.document.write('<p style="text-align: center;">Firma y Sello del Director/a</p>');
            printWindow.document.write('</body></html>');
            
            printWindow.document.close();
            printWindow.focus();
            printWindow.print();
        }
    </script>
</body>
</html>