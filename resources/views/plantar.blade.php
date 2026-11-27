<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cómo Plantar y Calendario de Cuidados - CBTa 35</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@700;800&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #fbf5f0; font-family: 'Plus Jakarta Sans', sans-serif; color: #2c2c2c; padding: 25px 40px 60px; position: relative; overflow-x: hidden; }
        .bg-leaf { position: fixed; pointer-events: none; z-index: 0; opacity: 0.45; fill: #f3d5c5; }
        .leaf-left { bottom: -20px; left: -20px; width: 220px; transform: rotate(15deg); }
        .leaf-right { bottom: -10px; right: -10px; width: 120px; transform: rotate(-10deg); }
        .container { max-width: 1150px; margin: 0 auto; position: relative; z-index: 1; }
        
        header { display: flex; justify-content: center; margin-bottom: 40px; }
        nav { background: #e6e6e6; padding: 15px 45px; border-radius: 50px; width: 100%; box-shadow: 0 4px 15px rgba(0,0,0,0.04); }
        nav ul { list-style: none; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 15px; }
        nav a { text-decoration: none; color: #1f1f1f; font-weight: 600; padding: 6px 14px; border-radius: 20px; transition: 0.3s; }
        nav a:hover, nav a.active { background: #9e3b76; color: #fff; }

        .page-header { text-align: center; margin-bottom: 35px; }
        .badge-top { display: inline-block; background: #d6f1e1; color: #266b46; font-weight: 700; font-size: 0.85rem; padding: 6px 16px; border-radius: 20px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
        .page-title { font-family: 'Nunito', sans-serif; color: #b88b72; font-size: 2.7rem; font-weight: 800; }

        /* Materiales */
        .tools-box { background: #fff; border-radius: 22px; padding: 30px; margin-bottom: 35px; border: 1px solid #f0e4dc; box-shadow: 0 8px 20px rgba(0,0,0,0.03); }
        .tools-box h2 { font-family: 'Nunito', sans-serif; color: #9e3b76; font-size: 1.5rem; margin-bottom: 16px; }
        .tools-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; }
        .tool-item { background: #fbf5f0; padding: 16px; border-radius: 15px; border-left: 4px solid #b88b72; font-size: 0.92rem; }
        .tool-item strong { display: block; color: #8c5a3c; margin-bottom: 4px; }

        /* Pasos */
        .panel { background: #d6f1e1; border-radius: 26px; padding: 40px; margin-bottom: 40px; }
        .panel h2 { font-family: 'Nunito', sans-serif; color: #266b46; font-size: 1.8rem; text-align: center; margin-bottom: 28px; }
        .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .step { background: #fff; padding: 26px; border-radius: 20px; box-shadow: 0 6px 15px rgba(0,0,0,0.04); }
        .num { background: #9e3b76; color: #fff; width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; margin-bottom: 14px; }
        h3 { color: #266b46; margin-bottom: 8px; font-family: 'Nunito', sans-serif; font-size: 1.18rem; }
        p { font-size: 0.94rem; line-height: 1.55; color: #333; text-align: justify; }

        /* --- SECCIÓN CALENDARIO INTERACTIVO DE CUIDADOS --- */
        .calendar-section {
            background: #ffffff;
            border-radius: 26px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid #f0e4dc;
        }
        .calendar-header {
            text-align: center;
            margin-bottom: 28px;
        }
        .calendar-header h2 {
            font-family: 'Nunito', sans-serif;
            color: #9e3b76;
            font-size: 1.9rem;
            margin-bottom: 8px;
        }
        .calendar-header p {
            text-align: center;
            color: #555;
            max-width: 680px;
            margin: 0 auto;
        }

        /* Selector de especies */
        .plant-selector {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
            margin-bottom: 30px;
        }
        .plant-btn {
            background: #fbf5f0;
            border: 2px solid #e6d5cb;
            color: #5c3d2e;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            padding: 10px 20px;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .plant-btn:hover {
            border-color: #9e3b76;
            color: #9e3b76;
        }
        .plant-btn.active {
            background: #9e3b76;
            border-color: #9e3b76;
            color: #ffffff;
            box-shadow: 0 5px 15px rgba(158, 59, 118, 0.25);
        }

        /* Ficha resumen de la especie seleccionada */
        .care-summary {
            background: #f4fbf7;
            border: 2px solid #d6f1e1;
            border-radius: 20px;
            padding: 25px 30px;
            margin-bottom: 30px;
        }
        .care-title-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 16px;
            border-bottom: 1px solid #d6f1e1;
            padding-bottom: 12px;
        }
        .care-title-row h3 {
            font-size: 1.45rem;
            color: #266b46;
            margin: 0;
        }
        .care-sci {
            font-style: italic;
            color: #666;
            font-size: 0.95rem;
            font-weight: 600;
        }
        .care-zone-badge {
            background: #266b46;
            color: #fff;
            font-size: 0.8rem;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 15px;
        }

        .care-details-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }
        .care-box {
            background: #ffffff;
            padding: 15px;
            border-radius: 14px;
            border: 1px solid #e1efe7;
        }
        .care-box span {
            display: block;
            font-size: 0.8rem;
            font-weight: 800;
            text-transform: uppercase;
            color: #9e3b76;
            margin-bottom: 5px;
        }
        .care-box p {
            font-size: 0.88rem;
            line-height: 1.45;
            text-align: left;
            color: #333;
        }

        /* Leyenda de colores del calendario */
        .calendar-legend {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 18px;
            margin-bottom: 22px;
            font-size: 0.86rem;
            font-weight: 600;
        }
        .legend-item {
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .dot {
            width: 14px;
            height: 14px;
            border-radius: 4px;
            display: inline-block;
        }
        .dot-plantar { background: #9e3b76; }
        .dot-riego { background: #3b82f6; }
        .dot-abono { background: #266b46; }
        .dot-poda { background: #d97706; }

        /* Cuadrícula de 12 meses */
        .months-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }
        .month-card {
            background: #fbf5f0;
            border-radius: 16px;
            padding: 16px;
            border: 1px solid #eadad0;
            transition: transform 0.2s;
        }
        .month-card:hover {
            transform: translateY(-3px);
        }
        .month-card.highlight-plant {
            background: #fdf2f8;
            border: 2px solid #9e3b76;
        }
        .month-name {
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 1.08rem;
            color: #2c2c2c;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .season-tag {
            font-size: 0.72rem;
            padding: 2px 8px;
            border-radius: 10px;
            background: #e6e6e6;
            color: #444;
        }
        .task-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .task-badge {
            font-size: 0.8rem;
            padding: 5px 9px;
            border-radius: 8px;
            font-weight: 600;
            line-height: 1.3;
        }
        .task-plantar { background: #fce7f3; color: #9e3b76; border-left: 3px solid #9e3b76; }
        .task-riego { background: #eff6ff; color: #1d4ed8; border-left: 3px solid #3b82f6; }
        .task-abono { background: #dcfce7; color: #15803d; border-left: 3px solid #266b46; }
        .task-poda { background: #fef3c7; color: #b45309; border-left: 3px solid #d97706; }

        @media (max-width: 950px) {
            .tools-grid, .steps, .care-details-grid, .months-grid { grid-template-columns: repeat(2, 1fr); }
            body { padding: 20px; }
            .page-title { font-size: 2.1rem; }
        }
        @media (max-width: 600px) {
            .tools-grid, .steps, .care-details-grid, .months-grid { grid-template-columns: 1fr; }
            .calendar-section, .panel { padding: 24px; }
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
                    <li><a href="{{ route('introduccion') }}">Introducción</a></li>
                    <li><a href="{{ route('beneficios') }}">Beneficios</a></li>
                    <li><a href="{{ route('especies') }}">Especies</a></li>
                    <li><a href="{{ route('plantar') }}" class="active">Plantar</a></li>
                    <li><a href="{{ route('acerca') }}">Acerca de</a></li>
                </ul>
            </nav>
        </header>

        <div class="page-header">
            <span class="badge-top">Manual Técnico de Campo</span>
            <h1 class="page-title">Cómo Plantar en Suelo Lacustre</h1>
        </div>

        <section class="tools-box">
            <h2> Materiales y Herramientas Necesarias</h2>
            <div class="tools-grid">
                <div class="tool-item"><strong>Pala recta y pico:</strong>Indispensables para romper la capa compacta franco-arcillosa.</div>
                <div class="tool-item"><strong>Composta orgánica:</strong>Para enriquecer el sustrato bajo en materia orgánica del plantel.</div>
                <div class="tool-item"><strong>Malla metálica fina:</strong>Barrera física en la cepa para proteger las raíces contra la tuza.</div>
                <div class="tool-item"><strong>Agua y cubetas:</strong>Para el riego inicial de establecimiento y mantenimiento en estiaje.</div>
            </div>
        </section>


        <!-- NUEVA SECCIÓN: CALENDARIO INTERACTIVO DE PLANTACIÓN Y CUIDADOS -->
        <section class="calendar-section">
            <div class="calendar-header">
                <span class="badge-top">Planificador Anual Valle de Chalco</span>
                <h2> Calendario Interactivo de Riego y Cuidados</h2>
                <p>Selecciona la especie que vas a plantar en el plantel o municipio para consultar su ficha de manejo y el cronograma mensual de cuidados.</p>
            </div>

            <!-- Botones de selección de planta -->
            <div class="plant-selector" id="plantSelector">
                <button class="plant-btn active" onclick="seleccionarPlanta('fresno', this)">🌳 Fresno</button>
                <button class="plant-btn" onclick="seleccionarPlanta('huizache', this)">🌿 Huizache</button>
                <button class="plant-btn" onclick="seleccionarPlanta('colorin', this)">🌺 Colorín</button>
                <button class="plant-btn" onclick="seleccionarPlanta('cedro', this)">🌲 Cedro Blanco</button>
                <button class="plant-btn" onclick="seleccionarPlanta('pino', this)">🏔️ Pino Greggii</button>
                <button class="plant-btn" onclick="seleccionarPlanta('jacaranda', this)">🌸 Jacaranda</button>
            </div>

            <!-- Ficha de cuidados específicos -->
            <div class="care-summary" id="careSummary"></div>

            <!-- Leyenda -->
            <div class="calendar-legend">
                <div class="legend-item"><span class="dot dot-plantar"></span> Mes ideal de plantación</div>
                <div class="legend-item"><span class="dot dot-riego"></span> Frecuencia de riego</div>
                <div class="legend-item"><span class="dot dot-abono"></span> Composta y control de tuza</div>
                <div class="legend-item"><span class="dot dot-poda"></span> Poda y protección invernal</div>
            </div>

            <!-- Cuadrícula de los 12 meses -->
            <div class="months-grid" id="monthsGrid"></div>
        </section>
    </div>

    <script>
        const datosPlantas = {
            fresno: {
                nombre: "Fresno",
                cientifico: "Fraxinus uhdei",
                zona: "CBTa 35 / Áreas Escolares",
                riego: "2 veces por semana en estiaje (20-25 L por cajete). En lluvias solo si hay sequía prolongada.",
                suelo: "Aportar 3 kg de composta madura en primavera y otoño para mejorar el suelo franco-arcilloso.",
                tuza: "Alta prioridad: colocar malla metálica en cepa y revisar montículos cada 15 días en raíces tiernas.",
                poda: "Poda de formación en invierno (enero-febrero) cuando pierde sus hojas para guiar un tronco recto.",
                meses: [
                    { mes: "Enero", estacion: "Estiaje / Frío", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 5 días" }, { tipo: "poda", texto: "✂️ Poda de formación" }] },
                    { mes: "Febrero", estacion: "Estiaje", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 2 veces/sem" }, { tipo: "abono", texto: "🌱 Revisión de cajete" }] },
                    { mes: "Marzo", estacion: "Estiaje", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 2-3 veces/sem" }, { tipo: "abono", texto: "🛡️ Monitoreo de tuza" }] },
                    { mes: "Abril", estacion: "Calor seco", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego abundante (25 L)" }, { tipo: "abono", texto: "🍂 Aplicar composta" }] },
                    { mes: "Mayo", estacion: "Transición", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 2 veces/sem" }, { tipo: "abono", texto: "⛏️ Abrir cepas 40x40" }] },
                    { mes: "Junio", estacion: "Lluvias", plantar: true, tareas: [{ tipo: "plantar", texto: "🌱 PLANTACIÓN IDEAL" }, { tipo: "abono", texto: "🛡️ Instalar malla tuza" }] },
                    { mes: "Julio", estacion: "Lluvias", plantar: true, tareas: [{ tipo: "plantar", texto: "🌱 Plantación y enraíce" }, { tipo: "riego", texto: "🌧️ Aprovechar lluvia" }] },
                    { mes: "Agosto", estacion: "Lluvias", plantar: false, tareas: [{ tipo: "abono", texto: "🌿 Deshierbe de cajete" }, { tipo: "riego", texto: "🌧️ Riego de auxilio" }] },
                    { mes: "Septiembre", estacion: "Lluvias", plantar: false, tareas: [{ tipo: "abono", texto: "🛡️ Revisar túneles tuza" }, { tipo: "poda", texto: "🪵 Revisar tutor/guía" }] },
                    { mes: "Octubre", estacion: "Otoño", plantar: false, tareas: [{ tipo: "abono", texto: "🍂 Reforzar composta" }, { tipo: "riego", texto: "💧 Riego 1 vez/sem" }] },
                    { mes: "Noviembre", estacion: "Estiaje", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 5 días" }, { tipo: "poda", texto: "❄️ Acolchado en base" }] },
                    { mes: "Diciembre", estacion: "Invierno", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego matutino" }, { tipo: "poda", texto: "❄️ Protección heladas" }] }
                ]
            },
            huizache: {
                nombre: "Huizache",
                cientifico: "Vachellia farnesiana",
                zona: "Nativa / CBTa 35",
                riego: "Muy bajo: 1 vez por semana en estiaje el primer año. Evitar encharcamientos prolongados.",
                suelo: "Fija nitrógeno de forma natural; basta con mezcla inicial de tierra y composta al plantar.",
                tuza: "Raíz pivotante profunda y resistente, pero requiere malla en los primeros 6 meses de vida.",
                poda: "Aclareo ligero de ramas bajas espinosas en febrero para facilitar el tránsito en áreas escolares.",
                meses: [
                    { mes: "Enero", estacion: "Estiaje / Frío", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 7 días" }, { tipo: "poda", texto: "❄️ Tolera heladas ligeras" }] },
                    { mes: "Febrero", estacion: "Estiaje", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 7 días" }, { tipo: "poda", texto: "✂️ Poda de ramas bajas" }] },
                    { mes: "Marzo", estacion: "Estiaje", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 5-6 días" }, { tipo: "abono", texto: "🛡️ Revisar madrigueras" }] },
                    { mes: "Abril", estacion: "Calor seco", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 1 vez/sem (15 L)" }, { tipo: "abono", texto: "🌿 Limpiar maleza" }] },
                    { mes: "Mayo", estacion: "Transición", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 1 vez/sem" }, { tipo: "abono", texto: "⛏️ Preparar cepas" }] },
                    { mes: "Junio", estacion: "Lluvias", plantar: true, tareas: [{ tipo: "plantar", texto: "🌱 PLANTACIÓN IDEAL" }, { tipo: "abono", texto: "🛡️ Malla y composta" }] },
                    { mes: "Julio", estacion: "Lluvias", plantar: true, tareas: [{ tipo: "plantar", texto: "🌱 Siembra en lluvias" }, { tipo: "riego", texto: "🌧️ Sin riego extra" }] },
                    { mes: "Agosto", estacion: "Lluvias", plantar: false, tareas: [{ tipo: "abono", texto: "🌱 Fijación de nitrógeno" }, { tipo: "riego", texto: "🌧️ Humedad natural" }] },
                    { mes: "Septiembre", estacion: "Lluvias", plantar: false, tareas: [{ tipo: "abono", texto: "🌿 Mantener cajete limpio" }, { tipo: "riego", texto: "🌧️ Drenar exceso agua" }] },
                    { mes: "Octubre", estacion: "Otoño", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 8 días" }, { tipo: "abono", texto: "🛡️ Compactar bordes" }] },
                    { mes: "Noviembre", estacion: "Estiaje", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 7 días" }, { tipo: "poda", texto: "🍂 Mulch de hojarasca" }] },
                    { mes: "Diciembre", estacion: "Invierno", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 7-10 días" }, { tipo: "abono", texto: "🛡️ Revisión general" }] }
                ]
            },
            colorin: {
                nombre: "Colorín",
                cientifico: "Erythrina americana",
                zona: "Nativa / CBTa 35",
                riego: "Moderado: 1 a 2 veces por semana en estiaje (15-20 L). Sus raíces almacenan humedad.",
                suelo: "Responde muy bien a composta rica en materia orgánica; también aporta nitrógeno al suelo.",
                tuza: "Sus raíces jóvenes son atractivas para la tuza; indispensable proteger con malla y compactar bien.",
                poda: "Poda suave después de la floración de primavera para estimular copa frondosa y polinizadores.",
                meses: [
                    { mes: "Enero", estacion: "Estiaje / Frío", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 6 días" }, { tipo: "poda", texto: "❄️ Proteger brotes tiernos" }] },
                    { mes: "Febrero", estacion: "Estiaje", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 1-2 veces/sem" }, { tipo: "abono", texto: "🍂 Composta ligera" }] },
                    { mes: "Marzo", estacion: "Floración", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 2 veces/sem" }, { tipo: "abono", texto: "🐝 Atrae polinizadores" }] },
                    { mes: "Abril", estacion: "Calor seco", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 2 veces/sem" }, { tipo: "poda", texto: "✂️ Poda post-floración" }] },
                    { mes: "Mayo", estacion: "Transición", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 2 veces/sem" }, { tipo: "abono", texto: "⛏️ Apertura de cepas" }] },
                    { mes: "Junio", estacion: "Lluvias", plantar: true, tareas: [{ tipo: "plantar", texto: "🌱 PLANTACIÓN IDEAL" }, { tipo: "abono", texto: "🛡️ Malla protectora" }] },
                    { mes: "Julio", estacion: "Lluvias", plantar: true, tareas: [{ tipo: "plantar", texto: "🌱 Enraizamiento activo" }, { tipo: "riego", texto: "🌧️ Humedad de lluvia" }] },
                    { mes: "Agosto", estacion: "Lluvias", plantar: false, tareas: [{ tipo: "abono", texto: "🛡️ Control de tuza" }, { tipo: "riego", texto: "🌧️ Riego solo en sequía" }] },
                    { mes: "Septiembre", estacion: "Lluvias", plantar: false, tareas: [{ tipo: "abono", texto: "🌿 Deshierbe manual" }, { tipo: "poda", texto: "🪵 Revisar tutor" }] },
                    { mes: "Octubre", estacion: "Otoño", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 1 vez/sem" }, { tipo: "abono", texto: "🍂 Reforzar cajete" }] },
                    { mes: "Noviembre", estacion: "Estiaje", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 6 días" }, { tipo: "poda", texto: "❄️ Acolchado protector" }] },
                    { mes: "Diciembre", estacion: "Invierno", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 7 días" }, { tipo: "poda", texto: "❄️ Cuidado de heladas" }] }
                ]
            },
            cedro: {
                nombre: "Cedro Blanco",
                cientifico: "Cupressus lusitanica",
                zona: "Valle de Chalco / Cortina Rompevientos",
                riego: "2 veces por semana durante el primer estiaje; luego resiste muy bien la sequía temporal.",
                suelo: "Tolera suelos arcillosos y ligeramente salinos si se descompacta bien la cepa de 40x40 cm.",
                tuza: "Mantener el cajete libre de maleza para detectar rápido cualquier túnel alrededor del tronco.",
                poda: "No despuntar la guía principal; solo retirar ramas secas inferiores en otoño.",
                meses: [
                    { mes: "Enero", estacion: "Estiaje / Frío", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 5 días" }, { tipo: "poda", texto: "🌲 Alta resistencia al frío" }] },
                    { mes: "Febrero", estacion: "Estiaje", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 2 veces/sem" }, { tipo: "abono", texto: "🛡️ Compactar cajete" }] },
                    { mes: "Marzo", estacion: "Vientos", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 2 veces/sem" }, { tipo: "abono", texto: "🌬️ Revisar firmeza" }] },
                    { mes: "Abril", estacion: "Calor seco", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 2 veces/sem" }, { tipo: "abono", texto: "🍂 Acolchado orgánico" }] },
                    { mes: "Mayo", estacion: "Transición", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 2 veces/sem" }, { tipo: "abono", texto: "⛏️ Trazar cortina" }] },
                    { mes: "Junio", estacion: "Lluvias", plantar: true, tareas: [{ tipo: "plantar", texto: "🌱 PLANTACIÓN IDEAL" }, { tipo: "abono", texto: "🌱 Composta en cepa" }] },
                    { mes: "Julio", estacion: "Lluvias", plantar: true, tareas: [{ tipo: "plantar", texto: "🌱 Siembra cortina" }, { tipo: "riego", texto: "🌧️ Lluvia natural" }] },
                    { mes: "Agosto", estacion: "Lluvias", plantar: false, tareas: [{ tipo: "abono", texto: "🌿 Limpiar alrededor" }, { tipo: "riego", texto: "🌧️ Sin riego extra" }] },
                    { mes: "Septiembre", estacion: "Lluvias", plantar: false, tareas: [{ tipo: "abono", texto: "🛡️ Revisar tuza" }, { tipo: "poda", texto: "✂️ Quitar ramas secas" }] },
                    { mes: "Octubre", estacion: "Otoño", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 1 vez/sem" }, { tipo: "abono", texto: "🍂 Composta otoñal" }] },
                    { mes: "Noviembre", estacion: "Estiaje", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 5 días" }, { tipo: "abono", texto: "🌿 Revisar cajete" }] },
                    { mes: "Diciembre", estacion: "Invierno", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 6 días" }, { tipo: "poda", texto: "🌲 Tolera heladas" }] }
                ]
            },
            pino: {
                nombre: "Pino Greggii",
                cientifico: "Pinus greggii",
                zona: "Volcán de Xico / Zonas Periféricas",
                riego: "1 a 2 veces por semana en estiaje durante el primer año; regula muy bien su transpiración.",
                suelo: "Prefiere suelos bien drenados; mezclar la tierra arcillosa con composta y algo de arena o tezontle.",
                tuza: "Revisar periódicamente la base del tallo en parcelas abiertas para evitar descalce por túneles.",
                poda: "Poda mínima; únicamente eliminación de ramas bajas muertas al cumplir 2 años.",
                meses: [
                    { mes: "Enero", estacion: "Estiaje / Frío", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 6 días" }, { tipo: "poda", texto: "🏔️ Resiste heladas" }] },
                    { mes: "Febrero", estacion: "Estiaje", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 1-2 veces/sem" }, { tipo: "abono", texto: "🛡️ Revisar suelo" }] },
                    { mes: "Marzo", estacion: "Estiaje", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 2 veces/sem" }, { tipo: "abono", texto: "🍂 Mulch de pino/hoja" }] },
                    { mes: "Abril", estacion: "Calor seco", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 2 veces/sem" }, { tipo: "abono", texto: "🌿 Control de maleza" }] },
                    { mes: "Mayo", estacion: "Transición", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 1-2 veces/sem" }, { tipo: "abono", texto: "⛏️ Cepas 40x40 cm" }] },
                    { mes: "Junio", estacion: "Lluvias", plantar: true, tareas: [{ tipo: "plantar", texto: "🌱 PLANTACIÓN IDEAL" }, { tipo: "abono", texto: "🌱 Sustratos drenados" }] },
                    { mes: "Julio", estacion: "Lluvias", plantar: true, tareas: [{ tipo: "plantar", texto: "🌱 Establecimiento" }, { tipo: "riego", texto: "🌧️ Lluvias de verano" }] },
                    { mes: "Agosto", estacion: "Lluvias", plantar: false, tareas: [{ tipo: "abono", texto: "🛡️ Monitoreo de tuza" }, { tipo: "riego", texto: "🌧️ Evitar encharcar" }] },
                    { mes: "Septiembre", estacion: "Lluvias", plantar: false, tareas: [{ tipo: "abono", texto: "🌿 Deshierbe de cajete" }, { tipo: "poda", texto: "🪵 Verificar verticalidad" }] },
                    { mes: "Octubre", estacion: "Otoño", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 1 vez/sem" }, { tipo: "abono", texto: "🍂 Composta ligera" }] },
                    { mes: "Noviembre", estacion: "Estiaje", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 6 días" }, { tipo: "abono", texto: "🛡️ Compactar bordes" }] },
                    { mes: "Diciembre", estacion: "Invierno", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 7 días" }, { tipo: "poda", texto: "🏔️ Adaptado al frío" }] }
                ]
            },
            jacaranda: {
                nombre: "Jacaranda",
                cientifico: "Jacaranda mimosifolia",
                zona: "Entorno Urbano / Camellones y Banquetas",
                riego: "2 veces por semana en temporada seca (20 L); reducir riego en invierno para inducir floración.",
                suelo: "Cepa profunda (50 cm) con composta para guiar raíces hacia abajo y proteger banquetas.",
                tuza: "Proteger el cepellón joven con malla y asegurar riego profundo para fomentar raíz vertical.",
                poda: "Poda estructural en verano (después de floración) para elevar la copa sobre banquetas.",
                meses: [
                    { mes: "Enero", estacion: "Estiaje / Frío", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego ligero cada 7 d" }, { tipo: "poda", texto: "❄️ Proteger ejemplares jóvenes" }] },
                    { mes: "Febrero", estacion: "Pre-floración", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 1 vez/sem" }, { tipo: "abono", texto: "🍂 Composta orgánica" }] },
                    { mes: "Marzo", estacion: "Floración", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 2 veces/sem" }, { tipo: "abono", texto: "🌸 Floración violeta" }] },
                    { mes: "Abril", estacion: "Calor seco", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 2 veces/sem" }, { tipo: "abono", texto: "🌿 Limpiar cajete" }] },
                    { mes: "Mayo", estacion: "Transición", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 2 veces/sem" }, { tipo: "poda", texto: "✂️ Poda de copa alta" }] },
                    { mes: "Junio", estacion: "Lluvias", plantar: true, tareas: [{ tipo: "plantar", texto: "🌱 PLANTACIÓN IDEAL" }, { tipo: "abono", texto: "⛏️ Cepa profunda + malla" }] },
                    { mes: "Julio", estacion: "Lluvias", plantar: true, tareas: [{ tipo: "plantar", texto: "🌱 Plantación urbana" }, { tipo: "riego", texto: "🌧️ Humedad natural" }] },
                    { mes: "Agosto", estacion: "Lluvias", plantar: false, tareas: [{ tipo: "abono", texto: "🛡️ Revisar raíces/tuza" }, { tipo: "poda", texto: "🪵 Guiar tronco recto" }] },
                    { mes: "Septiembre", estacion: "Lluvias", plantar: false, tareas: [{ tipo: "abono", texto: "🌿 Deshierbe urbano" }, { tipo: "riego", texto: "🌧️ Riego de auxilio" }] },
                    { mes: "Octubre", estacion: "Otoño", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego 1 vez/sem" }, { tipo: "abono", texto: "🍂 Reforzar composta" }] },
                    { mes: "Noviembre", estacion: "Estiaje", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego cada 6 días" }, { tipo: "poda", texto: "❄️ Acolchado en base" }] },
                    { mes: "Diciembre", estacion: "Invierno", plantar: false, tareas: [{ tipo: "riego", texto: "💧 Riego moderado" }, { tipo: "poda", texto: "❄️ Evitar heladas fuertes" }] }
                ]
            }
        };

        function seleccionarPlanta(clave, boton) {
            // Actualizar botón activo
            document.querySelectorAll('.plant-btn').forEach(btn => btn.classList.remove('active'));
            if (boton) boton.classList.add('active');

            const planta = datosPlantas[clave];

            // Renderizar ficha resumen
            document.getElementById('careSummary').innerHTML = `
                <div class="care-title-row">
                    <div>
                        <h3>${planta.nombre} <span class="care-sci">(${planta.cientifico})</span></h3>
                    </div>
                    <span class="care-zone-badge">${planta.zona}</span>
                </div>
                <div class="care-details-grid">
                    <div class="care-box">
                        <span>💧 Riego y Humedad</span>
                        <p>${planta.riego}</p>
                    </div>
                    <div class="care-box">
                        <span>🍂 Suelo y Composta</span>
                        <p>${planta.suelo}</p>
                    </div>
                    <div class="care-box">
                        <span>🛡️ Control de Tuza</span>
                        <p>${planta.tuza}</p>
                    </div>
                    <div class="care-box">
                        <span>✂️ Poda y Clima</span>
                        <p>${planta.poda}</p>
                    </div>
                </div>
            `;

            // Renderizar calendario de 12 meses
            const grid = document.getElementById('monthsGrid');
            grid.innerHTML = planta.meses.map(m => `
                <div class="month-card ${m.plantar ? 'highlight-plant' : ''}">
                    <div class="month-name">
                        <span>${m.mes}</span>
                        <span class="season-tag">${m.estacion}</span>
                    </div>
                    <ul class="task-list">
                        ${m.tareas.map(t => `<li class="task-badge task-${t.tipo}">${t.texto}</li>`).join('')}
                    </ul>
                </div>
            `).join('');
        }

        // Cargar Fresno por defecto al abrir la página
        seleccionarPlanta('fresno', document.querySelector('.plant-btn'));
    </script>
</body>
</html>