<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos Departamentales de Parvularia - El Salvador</title>
    
    <style>
        
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
            color: #333;
        }

        /* --- Encabezado y Navegación --- */
        .header {
            background-color: #004d99;
            color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .top-bar {
            background-color: #003366; 
            padding: 5px 20px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }
        .search-and-buttons {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .btn-alertas {
            background-color: #ff6600; 
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 0.8em;
            transition: background-color 0.3s;
        }
        .btn-alertas:hover {
            background-color: #cc5200;
        }
        .lang-switch {
            cursor: pointer;
            font-size: 0.8em;
            opacity: 0.7;
        }
        .lang-switch.active {
            opacity: 1;
            font-weight: bold;
        }
        .main-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }
        .title-area h1 {
            font-size: 1.5em;
            margin: 0;
            font-weight: 500;
        }
        .title-area h2 {
            font-size: 1em;
            margin: 0;
            font-weight: 300;
            opacity: 0.9;
        }
        .main-nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 20px;
        }
        .main-nav ul a {
            color: white;
            text-decoration: none;
            padding: 5px 0;
            transition: border-bottom 0.3s;
        }
        .main-nav ul a.active, .main-nav ul a:hover {
            border-bottom: 2px solid #ff6600;
        }

        /* --- Hero y Quick Links --- */
        .hero-section {
            background-color: #d0e6ff;
            padding: 40px 20px;
            text-align: center;
            color: #004d99;
        }
        .hero-section h2 {
            margin: 5px 0;
            font-size: 1.8em;
        }

        .quick-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            padding: 40px 20px;
            background-color: white;
            flex-wrap: wrap;
        }
        .link-card {
            display: block;
            flex-basis: 300px;
            padding: 20px;
            background-color: #f9f9f9;
            border-left: 5px solid #ff6600; 
            border-right: 5px solid #ff6600;
            border-radius: 8px;
            text-decoration: none;
            color: #333;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .link-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        .link-card h3 {
            color: #004d99;
            margin-top: 0;
            font-size: 1.1em;
        }
        .link-card p {
            font-size: 0.9em;
            color: #555;
        }

        /* --- Sección de Mapa/Distritos --- */
        .mapa-interactivo-container {
            padding: 40px 0; 
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
            background-color: #fff;
        }

        .mapa-interactivo-container h2 {
            color: #004d99;
            margin-bottom: 10px;
            border-bottom: 2px solid #ff6600;
            display: inline-block;
            padding-bottom: 5px;
        }

        .section-subtitle {
            margin-bottom: 30px;
            color: #555;
            font-style: italic;
            padding: 0 20px;
        }
        
        /* Contenedor Flex para la línea horizontal con scroll */
        .municipios-agrupados {
            display: flex;
            flex-wrap: nowrap; 
            gap: 25px;
            padding: 0 20px; 
            overflow-x: auto; 
            overflow-y: hidden;
            padding-bottom: 10px;
            margin-bottom: -10px;
            /* Opcional: Ocultar la barra de desplazamiento en algunos navegadores */
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
        /* Opcional: Ocultar la barra de desplazamiento en WebKit (Chrome, Safari) */
        .municipios-agrupados::-webkit-scrollbar {
            display: none;
        }


        /* 💡 AJUSTE CLAVE: Bloques de 180px de ancho 💡 */
        .municipio-card {
            flex: 0 0 180px; 
            min-width: 180px; /* NUEVO ANCHO MÁS PEQUEÑO */
            
            background-color: #f0f8ff; 
            border: 1px solid #004d99;
            border-radius: 10px;
            padding: 15px; /* Reduje el padding un poco */
            box-shadow: 0 6px 15px rgba(0, 77, 153, 0.1);
            text-align: left;
            transition: box-shadow 0.3s;
        }

        .municipio-card:hover {
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .municipio-card h3 {
            color: #004d99; 
            border-bottom: 3px solid #ff6600; 
            padding-bottom: 10px;
            margin-top: 0;
            margin-bottom: 15px; /* Reduje el margen un poco */
            font-size: 1.2em; /* Título un poco más pequeño */
        }

        .distritos-subgrid {
            display: flex;
            flex-direction: column; 
            gap: 8px; /* Reduje el gap */
            justify-content: flex-start;
        }

        .boton-distrito {
            display: block; 
            padding: 8px 10px; /* Reduje el padding del botón */
            text-decoration: none;
            color: white;
            background-color: #004d99; 
            border: 1px solid #004d99; 
            border-radius: 5px; 
            transition: background-color 0.3s, transform 0.3s, border-color 0.3s;
            font-weight: 600;
            text-align: center;
            font-size: 0.85em; /* Letra un poco más pequeña */
        }

        .boton-distrito:hover,
        .boton-distrito.active {
            background-color: #ff6600; 
            color: white;
            border-color: #cc5200;
            transform: translateY(-1px);
        }
        
        /* --- Pie de Página y Responsive --- */
        .footer {
            background-color: #313538ff;
            color: white;
            text-align: center;
            padding: 15px 20px;
            font-size: 0.8em;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .main-nav {
                flex-direction: column;
                align-items: flex-start;
            }
            .main-nav ul {
                padding-top: 10px;
                flex-wrap: wrap;
                gap: 10px;
            }
            /* Asegurar que el scroll horizontal funcione en móviles */
            .municipios-agrupados {
                padding-left: 10px;
                padding-right: 10px;
                /* No se necesita cambiar a grid: el flex y overflow-x lo manejan bien */
            }
            .quick-links {
                flex-direction: column;
                gap: 15px;
            }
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
                <li><a href="index.php" class="active">INICIO</a></li>
                <li><a href="servicios.php">SERVICIOS</a></li> 
                <li><a href="galeria_trabajo.php">NUESTRO TRABAJO</a></li>
                 <li><a href="formulario_subida.html">CONVOCATORIAS</a></li> 

                
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero-section">
            <div class="banner-content">
                <h2>UNIDAD DE PRIMERA INFANCIA</h2>
                <h2>Direccion Departamental de Educación de San Salvador</h2>
            </div>
        </section>
        
        <hr>
            <a href="mapa.html" class="link-card">
                <center><h3>CENTROS EDUCATIVOS.</h3>
                <p>Mapa con los municipios de San Salvador.</p></center>
            </a>
        </section>

        <section class="mapa-interactivo-container news-section">
            <h2>Seleccione un Municipio/Distrito</h2>
            <p class="section-subtitle">Explora la información por la nueva distribución territorial de San Salvador.</p>
            
            <div class="municipios-agrupados">

                <div class="municipio-card" id="ss_centro">
                    <h3>San Salvador Centro</h3>
                    <div class="distritos-subgrid">
                        <a href="san_salvador.html" class="boton-distrito">San Salvador</a>
                        <a href="mejicanos.html" class="boton-distrito">Mejicanos</a> 
                        <a href="ayutuxtepeque.html" class="boton-distrito">Ayutuxtepeque</a>
                        <a href="cuscatancingo.html" class="boton-distrito">Cuscatancingo</a>
                        <a href="cuidad_delgado.html" class="boton-distrito">Ciudad Delgado</a>
                    </div>
                </div>

                <div class="municipio-card" id="ss_sur">
                    <h3>San Salvador Sur</h3>
                    <div class="distritos-subgrid">
                        <a href="santo_tomas.html" class="boton-distrito">Santo Tomás</a>
                        <a href="texacuango.html" class="boton-distrito">Santiago Texacuangos</a>
                        <a href="panchimalco.html" class="boton-distrito">Panchimalco</a>
                        <a href="rosario.html" class="boton-distrito">Rosario de Mora</a>
                        <a href="san_marcos.html" class="boton-distrito">San Marcos</a>
                    </div>
                </div>

                <div class="municipio-card" id="ss_este">
                    <h3>San Salvador Este</h3>
                    <div class="distritos-subgrid">
                        <a href="san_martin.html" class="boton-distrito">San Martín</a>
                        <a href="ilopango.html" class="boton-distrito">Ilopango</a>
                        <a href="tonacatepeque.html" class="boton-distrito">Tonacatepeque</a>
                        <a href="soyapango.html" class="boton-distrito">Soyapango</a>
                    </div>
                </div>

                <div class="municipio-card" id="ss_oeste">
                    <h3>San Salvador Oeste</h3>
                    <div class="distritos-subgrid">
                        <a href="apopa.html" class="boton-distrito">Apopa</a>
                        <a href="nejapa.html" class="boton-distrito">Nejapa</a>
                    </div>
                </div>
                
                <div class="municipio-card" id="ss_norte">
                    <h3>San Salvador Norte</h3>
                    <div class="distritos-subgrid">
                        <a href="guazapa.html" class="boton-distrito">Guazapa</a>
                        <a href="aguilares.html" class="boton-distrito">Aguilares</a>
                        <a href="el_paisnal.html" class="boton-distrito">El Paisnal</a>
                    </div>
                </div>

            </div>

        </section>
        
        <footer class="footer">
        <p>&copy; 2025 Proyecto Primera Infancia y Parvularia | Ministerio de Educación El Salvador</p>
    </footer>
</body>
</html>