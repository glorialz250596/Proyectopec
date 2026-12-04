<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Introducción - Valle de Chalco y CBTa 35</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@700;800&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #fbf5f0; font-family: 'Plus Jakarta Sans', sans-serif; color: #2c2c2c; padding: 25px 40px 60px; position: relative; overflow-x: hidden; }
        .bg-leaf { position: fixed; pointer-events: none; z-index: 0; opacity: 0.45; fill: #f3d5c5; }
        .leaf-left { bottom: -20px; left: -20px; width: 220px; transform: rotate(15deg); }
        .leaf-right { bottom: -10px; right: -10px; width: 120px; transform: rotate(-10deg); }
        .container { max-width: 1150px; margin: 0 auto; position: relative; z-index: 1; }
        
        /* Navegación */
        header { display: flex; justify-content: center; margin-bottom: 40px; }
        nav { background: #e6e6e6; padding: 15px 45px; border-radius: 50px; width: 100%; box-shadow: 0 4px 15px rgba(0,0,0,0.04); }
        nav ul { list-style: none; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 15px; }
        nav a { text-decoration: none; color: #1f1f1f; font-weight: 600; padding: 6px 14px; border-radius: 20px; transition: 0.3s; }
        nav a:hover, nav a.active { background: #9e3b76; color: #fff; }

        /* Títulos */
        .page-header { text-align: center; margin-bottom: 40px; }
        .badge-top { display: inline-block; background: #d6f1e1; color: #266b46; font-weight: 700; font-size: 0.85rem; padding: 6px 16px; border-radius: 20px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
        .page-title { font-family: 'Nunito', sans-serif; color: #b88b72; font-size: 2.7rem; font-weight: 800; }

        /* Tarjetas */
        .section-card { background: #fff; border-radius: 26px; padding: 40px; margin-bottom: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); border: 1px solid #f0e4dc; }
        .cbta-card { background: linear-gradient(135deg, #fff 0%, #f4fbf7 100%); border: 2px solid #d6f1e1; }
        .content-grid { display: grid; grid-template-columns: 1.25fr 0.75fr; gap: 35px; align-items: start; }
        .content-grid.reverse { grid-template-columns: 0.75fr 1.25fr; }
        
        h2 { font-family: 'Nunito', sans-serif; color: #9e3b76; font-size: 1.85rem; margin-bottom: 18px; }
        p { line-height: 1.75; margin-bottom: 16px; text-align: justify; color: #333; font-size: 1.02rem; }

        /* Etiquetas */
        .tags-group { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px; }
        .pill { background: #fbf5f0; border: 1px solid #e3cfc3; color: #8c5a3c; padding: 6px 14px; border-radius: 20px; font-size: 0.88rem; font-weight: 700; }
        .pill.green { background: #d6f1e1; border-color: #bce4cc; color: #266b46; }

        /* Imágenes */
        .image-stack { display: flex; flex-direction: column; gap: 20px; }
        .img-frame { border-radius: 20px; overflow: hidden; box-shadow: 0 8px 20px rgba(0,0,0,0.08); background: #d6f1e1; }
        .img-frame.arch { border-radius: 120px 120px 20px 20px; }
        .img-frame img { width: 100%; height: 230px; object-fit: cover; display: block; transition: 0.4s; }
        .img-frame:hover img { transform: scale(1.05); }
        .img-caption { background: #266b46; color: #fff; font-size: 0.82rem; font-weight: 600; padding: 8px 15px; text-align: center; }

        /* Datos destacados CBTa 35 */
        .highlights-bar { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-top: 22px; }
        .highlight-item { background: #d6f1e1; padding: 16px; border-radius: 16px; text-align: center; }
        .highlight-item strong { display: block; color: #266b46; font-size: 1.15rem; font-family: 'Nunito', sans-serif; margin-bottom: 4px; }
        .highlight-item span { font-size: 0.85rem; font-weight: 600; }

        /* Recuadro Problemática de la Tuza (alineado desde la izquierda a ancho completo) */
        .problem-alert {
            margin-top: 32px;
            background-color: #fdf6f2;
            border-left: 6px solid #b88b72;
            border-radius: 18px;
            padding: 28px 32px;
            box-shadow: 0 6px 18px rgba(184, 139, 114, 0.12);
            width: 100%;
        }
        .problem-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 14px;
            flex-wrap: wrap;
        }
        .problem-badge {
            background-color: #b88b72;
            color: #ffffff;
            font-size: 0.8rem;
            font-weight: 800;
            padding: 6px 15px;
            border-radius: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.2;
        }
        .problem-alert h3 {
            font-family: 'Nunito', sans-serif;
            color: #8c5a3c;
            font-size: 1.4rem;
        }
        .problem-alert p {
            font-size: 1rem;
            margin-bottom: 16px;
            color: #3a3a3a;
        }
        .problem-list {
            list-style: none;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 10px;
        }
        .problem-list li {
            background: #ffffff;
            padding: 16px;
            border-radius: 14px;
            font-size: 0.92rem;
            line-height: 1.5;
            border: 1px solid #eedfd6;
        }
        .problem-list strong {
            color: #9e3b76;
            display: block;
            margin-bottom: 5px;
        }

        @media (max-width: 950px) {
            body { padding: 20px; }
            .content-grid, .content-grid.reverse, .highlights-bar { grid-template-columns: 1fr; }
            .problem-list { grid-template-columns: repeat(2, 1fr); }
            .page-title { font-size: 2.1rem; }
            .section-card { padding: 25px; }
        }

        @media (max-width: 600px) {
            .problem-list { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <svg class="bg-leaf leaf-left" viewBox="0 0 100 160"><path d="M50,155 Q50,80 50,10 M50,130 Q20,120 15,95 Q35,105 50,125 M50,130 Q80,120 85,95 Q65,105 50,125 M50,100 Q20,90 15,65 Q35,75 50,95 M50,100 Q80,90 85,65 Q65,75 50,95 M50,70 Q25,60 20,35 Q38,45 50,65 M50,70 Q75,60 80,35 Q62,45 50,65 M50,40 Q35,25 50,5 Q65,25 50,40" stroke="#f3d5c5" stroke-width="3" stroke-linecap="round"/></svg>
    <svg class="bg-leaf leaf-right" viewBox="0 0 100 160"><path d="M50,155 Q50,80 50,10 M50,130 Q20,120 15,95 Q35,105 50,125 M50,130 Q80,120 85,95 Q65,105 50,125 M50,100 Q20,90 15,65 Q35,75 50,95 M50,100 Q80,90 85,65 Q65,75 50,95 M50,70 Q25,60 20,35 Q38,45 50,65 M50,70 Q75,60 80,35 Q62,45 50,65 M50,40 Q35,25 50,5 Q65,25 50,40" stroke="#f3d5c5" stroke-width="3" stroke-linecap="round"/></svg>

    <div class="container">
        <header>
            <nav>
                <ul>
                    <li><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li><a href="{{ route('introduccion') }}" class="active">Introducción</a></li>
                    <li><a href="{{ route('beneficios') }}">Beneficios</a></li>
                    <li><a href="{{ route('especies') }}">Especies</a></li>
                    <li><a href="{{ route('plantar') }}">Plantar</a></li>
                    <li><a href="{{ route('acerca') }}">Acerca de</a></li>
                </ul>
            </nav>
        </header>

        <div class="page-header">
            <span class="badge-top">Contexto Regional y Escolar</span>
            <h1 class="page-title">Introducción a la Reforestación</h1>
        </div>

        <!-- BLOQUE 1: VALLE DE CHALCO -->
        <section class="section-card">
            <div class="content-grid">
                <div>
                    <h2> La Reforestación en Valle de Chalco</h2>
                    <p>La viabilidad de la reforestación en el municipio de <strong>Valle de Chalco Solidaridad</strong> responde a criterios ecológicos, edáficos y climáticos estrictos, determinados por la historia geológica de la región. Al encontrarse asentado sobre el antiguo vaso del Lago de Chalco, el territorio presenta un suelo de origen lacustre caracterizado por una alta densidad arcillosa, baja oxigenación y concentraciones elevadas de salinidad. Las especies seleccionadas para los programas de reforestación urbana y ambiental poseen sistemas radiculares adaptables y una alta tolerancia osmótica, lo que les permite establecerse y absorber nutrientes eficientemente en estas condiciones de sustrato compacto.</p>
                    <p>A nivel microclimático, la demarcación experimenta un régimen templado subhúmedo con una marcada estacionalidad, definida por un periodo de lluvias concentrado en los meses de verano y una prolongada temporada de estiaje acompañada de bajas temperaturas invernales. Coníferas y cupresáceas como el <strong>cedro blanco</strong> y los <strong>pinos Greggii y Ayacahuite</strong> cuentan con mecanismos evolutivos de resistencia a la sequía y regulación de la transpiración, asegurando un porcentaje óptimo de supervivencia frente a la escasez hídrica temporal y las heladas ligeras de la periferia del Valle de México.</p>
                    <p>En el entorno urbano del municipio, la selección de especies también atiende a la gestión de la infraestructura civil. Árboles como la <strong>jacaranda</strong> y el <strong>cedro limón</strong> muestran un desarrollo radicular que, bajo un manejo adecuado, tiende a la profundidad o al crecimiento controlado, minimizando el riesgo de fractura en pavimentos, banquetas y redes de drenaje local. Por otro lado, en las zonas de conservación y transición agrícola, particularmente en las laderas del <strong>Volcán de Xico</strong> y las áreas de humedales, la introducción de vegetación nativa y plantas polinizadoras cumple una función crucial en la restauración ecológica. Estas especies estabilizan los horizontes superficiales del suelo, mitigan la erosión eólica y fomentan las interacciones biológicas con la fauna local, consolidando la viabilidad técnica de los esfuerzos de reforestación en la zona.</p>

                    <div class="tags-group">
                        <span class="pill">Cedro Blanco</span>
                        <span class="pill">Pino Greggii y Ayacahuite</span>
                        <span class="pill">Jacaranda</span>
                        <span class="pill">Cedro Limón</span>
                        <span class="pill green">Volcán de Xico</span>
                        <span class="pill green">Suelo Lacustre</span>
                    </div>
                </div>

                <div class="image-stack">
                    <div class="img-frame arch">
                        <img src="https://images.unsplash.com/photo-1513836279014-a89f7a76ae86?auto=format&fit=crop&w=700&q=80" alt="Coníferas y pinos">
                        <div class="img-caption">Coníferas resistentes al estiaje y heladas</div>
                    </div>
                    <div class="img-frame">
                        <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=700&q=80" alt="Restauración de suelos">
                        <div class="img-caption">Restauración ecológica y control de erosión</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- BLOQUE 2: CBTA 35 Y PROBLEMÁTICA DE LA TUZA -->
        <section class="section-card cbta-card">
            <div class="content-grid reverse">
                <!-- Solo las 2 imágenes principales -->
                <div class="image-stack">
                    <div class="img-frame">
                        <img src="https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=700&q=80" alt="Preparación de cepa">
                        <div class="img-caption">Cepas de 40 cm enriquecidas con composta</div>
                    </div>
                    <div class="img-frame">
                        <img src="https://images.unsplash.com/photo-1591857177580-dc82b9ac4e1e?auto=format&fit=crop&w=700&q=80" alt="Plántulas nativas">
                        <div class="img-caption">Especies nativas: Fresno, Huizache y Colorín</div>
                    </div>
                </div>

                <div>
                    <h2>La Reforestación en el CBTa 35</h2>
                    <p>La reforestación en el <strong>CBTa 35</strong> se enfrenta a un suelo de origen lacustre y uso agropecuario, caracterizado por ser franco-arcilloso, compacto, con tendencia a la alcalinidad y bajo en materia orgánica. Para llevar a cabo una reforestación exitosa en este plantel, el proceso debe iniciar con la descompactación del terreno mediante la apertura de cepas amplias de <strong>cuarenta centímetros por lado</strong>, las cuales deben enriquecerse con composta para mejorar la filtración y nutrición del suelo.</p>
                    <p>Es fundamental seleccionar especies nativas o altamente adaptadas al clima de Valle de Chalco, como el <strong>fresno</strong>, el <strong>huizache</strong> o el <strong>colorín</strong>, programando la plantación estrictamente al inicio de la temporada de lluvias para asegurar el enraizamiento natural. Finalmente, el proceso se consolida retirando correctamente el plástico del vivero, compactando la tierra suavemente para evitar bolsas de aire, y construyendo un cajete que retenga el agua durante los riegos de mantenimiento necesarios en la época de estiaje.</p>

                    <div class="highlights-bar">
                        <div class="highlight-item">
                            <strong>40 x 40 cm</strong>
                            <span>Cepa con composta</span>
                        </div>
                        <div class="highlight-item">
                            <strong>Especies Nativas</strong>
                            <span>Fresno, Huizache y Colorín</span>
                        </div>
                        <div class="highlight-item">
                            <strong>Cajete Hídrico</strong>
                            <span>Retención en estiaje</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PROBLEMÁTICA DETECTADA: LA TUZA (ALINEADA A LA IZQUIERDA A TODO LO ANCHO) -->
            <div class="problem-alert">
                <div class="problem-header">
                    <span class="problem-badge">Problemática en el Plantel</span>
                    <h3>Incidencia de la Tuza (Familia Geomyidae)</h3>
                </div>
                Problemática en el CBTa 35: Incidencia de la Tuza</h2>
                    <p>Dentro de las áreas verdes y parcelas agropecuarias del <strong>CBTa 35</strong>, uno de los principales factores biológicos que comprometen el éxito de la reforestación es la presencia de la <strong>tuza</strong> (roedor estrictamente subterráneo perteneciente a la familia <em>Geomyidae</em>). Al poseer hábitos fosoriales, este animal excava extensas redes de túneles y galerías debajo de la superficie del suelo franco-arcilloso, dejando montículos de tierra removida y hoyos visibles en el terreno.</p>
                    <p>Esta actividad subterránea afecta de manera crítica a los árboles recién plantados debido a tres mecanismos principales: en primer lugar, se alimentan directamente de las raíces tiernas, bulbos y cortezas subterráneas de las plántulas jóvenes; en segundo lugar, sus galerías atraviesan por debajo de las cepas generando bolsas de aire que deshidratan el cepellón y provocan el hundimiento o pérdida de verticalidad del árbol; y finalmente, los túneles drenan rápidamente el agua acumulada en los cajetes durante los riegos de auxilio en la temporada de estiaje.</p>
                    <p>Para contrarrestar esta problemática y asegurar el prendimiento de especies como el fresno, el huizache y el colorín en el plantel, es indispensable integrar medidas preventivas durante la plantación. Entre ellas destacan la colocación de barreras físicas (como malla metálica fina recubriendo el fondo y las paredes de la cepa), una compactación firme del sustrato para eliminar oquedades y el monitoreo constante de montículos nuevos en las zonas reforestadas.</p>
                <ul class="problem-list">
                    <li>
                        <strong>Daño directo a raíces:</strong>
                        Se alimentan de raíces tiernas, bulbos y cortezas subterráneas, debilitando o secando las plántulas jóvenes.
                    </li>
                    <li>
                        <strong>Bolsas de aire y desecación:</strong>
                        Sus túneles pasan por debajo de las cepas, deshidratando el cepellón y provocando que el árbol se hunda o pierda estabilidad.
                    </li>
                    <li>
                        <strong>Pérdida de agua de riego:</strong>
                        Las galerías subterráneas drenan rápidamente el agua acumulada en los cajetes durante la temporada de estiaje.
                    </li>
                    <li>
                        <strong>Medidas preventivas:</strong>
                        Uso de barreras físicas (malla metálica fina en la cepa), compactación firme del suelo y monitoreo constante de montículos.
                    </li>
                </ul>
            </div>
        </section>
    </div>

</body>
</html>