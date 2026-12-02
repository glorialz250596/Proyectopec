<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Especies - Valle de Chalco y CBTa 35</title>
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

        .page-header { text-align: center; margin-bottom: 40px; }
        .badge-top { display: inline-block; background: #d6f1e1; color: #266b46; font-weight: 700; font-size: 0.85rem; padding: 6px 16px; border-radius: 20px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
        .page-title { font-family: 'Nunito', sans-serif; color: #b88b72; font-size: 2.7rem; font-weight: 800; }

        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; }
        .card { background: #fff; border-radius: 22px; overflow: hidden; box-shadow: 0 8px 20px rgba(0,0,0,0.04); border: 1px solid #f0e4dc; transition: 0.3s; }
        .card:hover { transform: translateY(-6px); }
        .card img { width: 100%; height: 200px; object-fit: cover; display: block; }
        .info { padding: 24px; }
        .tag { background: #d6f1e1; color: #266b46; font-size: 0.78rem; font-weight: 800; padding: 4px 12px; border-radius: 12px; text-transform: uppercase; }
        .tag.urban { background: #fbf5f0; color: #8c5a3c; border: 1px solid #e3cfc3; }
        h3 { color: #9e3b76; margin: 12px 0 3px; font-size: 1.35rem; font-family: 'Nunito', sans-serif; }
        .sci { display: block; font-style: italic; font-size: 0.88rem; color: #777; margin-bottom: 10px; }
        p { font-size: 0.94rem; line-height: 1.55; color: #444; text-align: justify; }

        @media (max-width: 900px) { .grid { grid-template-columns: 1fr; } body { padding: 20px; } .page-title { font-size: 2.1rem; } }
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
                    <li><a href="{{ route('especies') }}" class="active">Especies</a></li>
                    <li><a href="{{ route('plantar') }}">Plantar</a></li>
                    <li><a href="{{ route('acerca') }}">Acerca de</a></li>
                </ul>
            </nav>
        </header>

        <div class="page-header">
            <span class="badge-top">Flora Adaptada al Suelo Lacustre</span>
            <h1 class="page-title">Especies Recomendadas</h1>
        </div>

        <main class="grid">
            <article class="card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS6Zeomg6fteA9BYUHwnrFB__lSkJ5OrVijj29SKdKTzA&s=10" alt="Fresno">
                <div class="info">
                    <span class="tag">CBTa 35 / Plantel</span>
                    <h3>Fresno</h3>
                    <span class="sci">Fraxinus uhdei</span>
                    <p>Árbol caducifolio de rápido crecimiento y gran porte. Posee alta tolerancia a suelos franco-arcillosos, húmedos o ligeramente alcalinos, brindando sombra amplia en áreas escolares.</p>
                </div>
            </article>

            <article class="card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSu2kckrVpdEhBLnCrFrtvmk_PHISuw1nL9BKLFAAQo3g&s=10" alt="Huizache">
                <div class="info">
                    <span class="tag">Nativa / CBTa 35</span>
                    <h3>Huizache</h3>
                    <span class="sci">Vachellia farnesiana</span>
                    <p>Especie nativa sumamente rústica, resistente a la sequía prolongada, heladas ligeras y suelos compactos. Como leguminosa, fija nitrógeno y mejora la fertilidad del terreno.</p>
                </div>
            </article>

            <article class="card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQhcnjGQDLDvjPuHf6p9P2pKJV-zKZ02nioidZk4mUoVw&s=10" alt="Colorín">
                <div class="info">
                    <span class="tag">Nativa / CBTa 35</span>
                    <h3>Colorín</h3>
                    <span class="sci">Erythrina americana</span>
                    <p>Árbol nativo del centro de México de fácil adaptación a condiciones agropecuarias. Sus flores atraen aves polinizadoras como colibríes y sus raíces retienen el suelo superficial.</p>
                </div>
            </article>

            <article class="card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQUr9ZqJo5gNChVgkn5BRFx6WKulxcOgRAFJpEERUsyNA&s=10" alt="Cedro Blanco">
                <div class="info">
                    <span class="tag urban">Valle de Chalco</span>
                    <h3>Cedro Blanco</h3>
                    <span class="sci">Cupressus lusitanica</span>
                    <p>Conífera perennifolia con gran resistencia al estiaje y bajas temperaturas invernales. Funciona eficazmente como cortina rompevientos para frenar la erosión eólica.</p>
                </div>
            </article>

            <article class="card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTjP2RZMPqCTtSr3NCOiHru8gUifNGeOlp66YXn88DZrQ&s=10" alt="Pino Greggii">
                <div class="info">
                    <span class="tag urban">Volcán de Xico</span>
                    <h3>Pino Greggii</h3>
                    <span class="sci">Pinus greggii</span>
                    <p>Especie forestal destacada por su tolerancia a la escasez hídrica y suelos degradados, manteniendo un alto porcentaje de supervivencia en laderas y zonas periféricas.</p>
                </div>
            </article>

            <article class="card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSkMiwVD66reo-Gyi06AyDneSusYI5CfnKSeL4gCNhL8g&s=10" alt="Jacaranda">
                <div class="info">
                    <span class="tag urban">Entorno Urbano</span>
                    <h3>Jacaranda</h3>
                    <span class="sci">Jacaranda mimosifolia</span>
                    <p>Árbol ornamental de raíces manejables que, con cepas adecuadas, minimiza daños en banquetas y redes de drenaje municipal, aportando sombra y estética urbana.</p>
                </div>
            </article>
        </main>
    </div>
</body>
</html>