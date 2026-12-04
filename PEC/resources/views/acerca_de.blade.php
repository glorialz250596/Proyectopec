<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acerca de - Cuidemos al planeta | CBTa 35</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@700;800&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #fbf5f0; font-family: 'Plus Jakarta Sans', sans-serif; color: #2c2c2c; padding: 25px 40px 60px; position: relative; overflow-x: hidden; }
        .bg-leaf { position: fixed; pointer-events: none; z-index: 0; opacity: 0.45; fill: #f3d5c5; }
        .leaf-left { bottom: -20px; left: -20px; width: 220px; transform: rotate(15deg); }
        .leaf-right { bottom: -10px; right: -10px; width: 120px; transform: rotate(-10deg); }
        .container { max-width: 1200px; margin: 0 auto; position: relative; z-index: 1; }
        
        /* Navegación */
        header { display: flex; justify-content: center; margin-bottom: 40px; }
        nav { background: #e6e6e6; padding: 15px 45px; border-radius: 50px; width: 100%; box-shadow: 0 4px 15px rgba(0,0,0,0.04); }
        nav ul { list-style: none; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 15px; }
        nav a { text-decoration: none; color: #1f1f1f; font-weight: 600; padding: 6px 14px; border-radius: 20px; transition: 0.3s; }
        nav a:hover, nav a.active { background: #9e3b76; color: #fff; }

        /* Tarjeta Principal Acerca de */
        .about {
            background: #fff;
            border-radius: 26px;
            padding: 45px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            border: 1px solid #f0e4dc;
            margin-bottom: 40px;
        }
        .badge-top {
            display: inline-block;
            background: #d6f1e1;
            color: #266b46;
            font-weight: 700;
            font-size: 0.85rem;
            padding: 6px 16px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }
        h1 { font-family: 'Nunito', sans-serif; color: #b88b72; font-size: 2.6rem; margin-bottom: 16px; }
        .desc { max-width: 780px; margin: 0 auto 35px; line-height: 1.75; font-size: 1.05rem; color: #3a3a3a; }

        .info-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; max-width: 900px; margin: 0 auto 35px; text-align: left; }
        .info-box { background: #fbf5f0; padding: 20px; border-radius: 18px; border-left: 5px solid #9e3b76; }
        .info-box span { display: block; font-size: 0.8rem; text-transform: uppercase; font-weight: 800; color: #8c5a3c; margin-bottom: 5px; }
        .info-box strong { color: #2c2c2c; font-size: 1.02rem; }

        .autor { display: inline-block; background: #d6f1e1; color: #266b46; font-weight: 800; padding: 14px 32px; border-radius: 30px; font-size: 1.08rem; }

        /* Apartado: Galería del CBTa 35 (2 Columnas Grandes y Visibles) */
        .school-section {
            background: linear-gradient(135deg, #ffffff 0%, #f4fbf7 100%);
            border-radius: 26px;
            padding: 45px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            border: 2px solid #d6f1e1;
        }
        .school-header {
            text-align: center;
            margin-bottom: 35px;
        }
        .school-header h2 {
            font-family: 'Nunito', sans-serif;
            color: #9e3b76;
            font-size: 2.1rem;
            margin-bottom: 10px;
        }
        .school-header p {
            max-width: 760px;
            margin: 0 auto;
            color: #444;
            line-height: 1.65;
            font-size: 1rem;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }
        .photo-card {
            background: #ffffff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.06);
            border: 1px solid #e3efe8;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }
        .photo-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 32px rgba(38, 107, 70, 0.16);
        }
        .photo-wrapper {
            position: relative;
            width: 100%;
            height: 340px;
            overflow: hidden;
            background: #e8f5ee;
        }
        .photo-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 25%;
            display: block;
            transition: transform 0.4s ease;
        }
        .photo-card:hover .photo-wrapper img {
            transform: scale(1.04);
        }
        .photo-tag {
            position: absolute;
            top: 14px;
            left: 14px;
            background: rgba(38, 107, 70, 0.92);
            color: #fff;
            font-size: 0.8rem;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .zoom-hint {
            position: absolute;
            bottom: 12px;
            right: 12px;
            background: rgba(255, 255, 255, 0.9);
            color: #266b46;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 10px;
            opacity: 0;
            transition: opacity 0.25s;
        }
        .photo-card:hover .zoom-hint {
            opacity: 1;
        }
        .photo-info {
            padding: 22px 25px;
        }
        .photo-info h3 {
            font-family: 'Nunito', sans-serif;
            color: #266b46;
            font-size: 1.3rem;
            margin-bottom: 6px;
        }
        .photo-info p {
            font-size: 0.95rem;
            line-height: 1.55;
            color: #444;
        }

        /* Modal ampliado para ver la fotografía completa */
        .lightbox {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 15, 15, 0.88);
            z-index: 999;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }
        .lightbox.open {
            display: flex;
        }
        .lightbox-content {
            background: #fff;
            border-radius: 22px;
            max-width: 1050px;
            width: 100%;
            overflow: hidden;
            position: relative;
            box-shadow: 0 25px 60px rgba(0,0,0,0.5);
        }
        .lightbox-content img {
            width: 100%;
            max-height: 75vh;
            object-fit: contain;
            background: #1a1a1a;
            display: block;
        }
        .lightbox-caption {
            padding: 20px 28px;
        }
        .lightbox-caption h3 {
            font-family: 'Nunito', sans-serif;
            color: #9e3b76;
            font-size: 1.4rem;
            margin-bottom: 5px;
        }
        .lightbox-caption p {
            color: #444;
            font-size: 0.98rem;
        }
        .close-btn {
            position: absolute;
            top: 14px;
            right: 14px;
            background: #9e3b76;
            color: #fff;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 1.4rem;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }

        @media (max-width: 850px) {
            .info-grid, .gallery-grid { grid-template-columns: 1fr; }
            .photo-wrapper { height: 280px; }
            body { padding: 20px; }
            .about, .school-section { padding: 30px 20px; }
            h1 { font-size: 2.1rem; }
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
                    <li><a href="{{ route('plantar') }}">Plantar</a></li>
                    <li><a href="{{ route('acerca') }}" class="active">Acerca de</a></li>
                </ul>
            </nav>
        </header>

        <main class="about">
            <span class="badge-top">Ficha Institucional</span>
            <h1>Acerca del Proyecto</h1>
            <p class="desc">
                Plataforma digital de divulgación ambiental y técnica diseñada para documentar, guiar y fortalecer las jornadas de reforestación en el municipio de Valle de Chalco Solidaridad y dentro de las instalaciones del CBTa No. 35, atendiendo las condiciones reales de su suelo lacustre y fauna local.
            </p>

            <div class="info-grid">
                <div class="info-box">
                    <span>Institución Educativa</span>
                    <strong>Centro de Bachillerato Tecnológico Agropecuario No. 35 (CBTa 35)</strong>
                </div>
                <div class="info-box">
                    <span>Ubicación Geográfica</span>
                    <strong>Valle de Chalco Solidaridad, Estado de México</strong>
                </div>
                <div class="info-box">
                    <span>Enfoque Técnico</span>
                    <strong>Restauración de Suelo Lacustre y Control Biológico</strong>
                </div>
            </div>

            <div class="autor">Desarrollado por: LUNA GONZÁLEZ GLORIA SARAHI</div>
        </main>

        <section class="school-section">
            <div class="school-header">
                <span class="badge-top">Galería Escolar</span>
                <h2> Conoce Nuestro Plantel: CBTa No. 35</h2>
                <p>
                    El Centro de Bachillerato Tecnológico Agropecuario No. 35 forma estudiantes comprometidos con el desarrollo sustentable, el manejo agrop ecuario y la conservación ecológica en Valle de Chalco Solidaridad. Haz clic en cualquier fotografía para ampliarla:
                </p>
            </div>

            <div class="gallery-grid">
                <div class="photo-card" onclick="abrirFoto(this)">
                    <div class="photo-wrapper">
                        <img src="{{ asset('imagenes/img1.jpg') }}" alt="Instalaciones del CBTa 35">
                        <span class="zoom-hint"> Ampliar foto</span>
                    </div>
                    
                </div>

                <div class="photo-card" onclick="abrirFoto(this)">
                    <div class="photo-wrapper">
                        <img src="{{ asset('imagenes/img2.jpg') }}" alt="Parcelas y terreno del CBTa 35">
                        <span class="zoom-hint"> Ampliar foto</span>
                    </div>
                </div>

                <div class="photo-card" onclick="abrirFoto(this)">
                    <div class="photo-wrapper">
                        <img src="{{ asset('imagenes/img3.jpg') }}" alt="Vivero escolar CBTa 35">
                        <span class="zoom-hint"> Ampliar foto</span>
                    </div>
                </div>

                <div class="photo-card" onclick="abrirFoto(this)">
                    <div class="photo-wrapper">
                        <img src="{{ asset('imagenes/img4.jpg') }}" alt="Preparación de cepas en el CBTa 35">
                        <span class="zoom-hint"> Ampliar foto</span>
                    </div>
                </div>

                <div class="photo-card" onclick="abrirFoto(this)">
                    <div class="photo-wrapper">
                        <img src="{{ asset('imagenes/img5.jpg') }}" alt="Árboles del CBTa 35">
                        <span class="zoom-hint">Ampliar foto</span>
                    </div>
                </div>

                <div class="photo-card" onclick="abrirFoto(this)">
                    <div class="photo-wrapper">
                        <img src="{{ asset('imagenes/img6.jpg') }}" alt="Comunidad estudiantil reforestando">
                        <span class="zoom-hint"> Ampliar foto</span>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="lightbox" id="lightbox" onclick="cerrarFoto(event)">
        <div class="lightbox-content">
            <button class="close-btn" onclick="cerrarFoto(event, true)">×</button>
            <img id="lightboxImg" src="" alt="">
            <div class="lightbox-caption">
                <h3 id="lightboxTitle"></h3>
                <p id="lightboxDesc"></p>
            </div>
        </div>
    </div>

    <script>
        function abrirFoto(card) {
            const img = card.querySelector('img').src;
            const title = card.querySelector('h3').innerText;
            const desc = card.querySelector('p').innerText;

            document.getElementById('lightboxImg').src = img;
            document.getElementById('lightboxTitle').innerText = title;
            document.getElementById('lightboxDesc').innerText = desc;
            document.getElementById('lightbox').classList.add('open');
        }

        function cerrarFoto(e, forzar = false) {
            if (forzar || e.target.id === 'lightbox') {
                document.getElementById('lightbox').classList.remove('open');
            }
        }
    </script>
</body>
</html>