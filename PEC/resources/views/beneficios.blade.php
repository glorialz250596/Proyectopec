<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beneficios - Valle de Chalco y CBTa 35</title>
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

        .group-title { font-family: 'Nunito', sans-serif; color: #9e3b76; font-size: 1.6rem; margin: 30px 0 18px; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 22px; }

        .card { background: #fff; padding: 30px; border-radius: 22px; box-shadow: 0 8px 20px rgba(0,0,0,0.03); border-bottom: 5px solid #b88b72; transition: 0.3s; }
        .card.green-border { border-bottom-color: #266b46; background: linear-gradient(180deg, #fff 0%, #f5fbf7 100%); }
        .card:hover { transform: translateY(-5px); }
        .icon { width: 52px; height: 52px; background: #fbf5f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 14px; }
        .card h3 { color: #9e3b76; font-size: 1.2rem; margin-bottom: 10px; font-family: 'Nunito', sans-serif; }
        .card p { font-size: 0.96rem; line-height: 1.6; color: #444; text-align: justify; }

        @media (max-width: 900px) { .grid, .grid-2 { grid-template-columns: 1fr; } body { padding: 20px; } .page-title { font-size: 2.1rem; } }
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
                    <li><a href="{{ route('beneficios') }}" class="active">Beneficios</a></li>
                    <li><a href="{{ route('especies') }}">Especies</a></li>
                    <li><a href="{{ route('plantar') }}">Plantar</a></li>
                    <li><a href="{{ route('acerca') }}">Acerca de</a></li>
                </ul>
            </nav>
        </header>

        <div class="page-header">
            <span class="badge-top">Impacto Ambiental y Escolar</span>
            <h1 class="page-title">Beneficios de la Reforestación</h1>
        </div>

        
        <div class="grid">
            <div class="card">
         
                <h3>Reforestación Para Mitigar El Cambio Climático</h3>
                <p>La liberación excesiva de carbono es uno de los principales problemas del calentamiento global y es aquí donde la reforestación combate el cambio climático. ¿Cómo afecta la reforestación al ciclo del carbono? En el proceso de fotosíntesis, los árboles absorben carbono y lo convierten en nutrientes necesarios para su desarrollo. Cuanto más joven es el bosque, más carbono puede almacenar. La madera secada en horno tiene un 50% de carbono, lo que significa que la capacidad de los árboles para acumular carbono es impresionante. Además, gran parte de este se almacena en los suelos forestales. Por ello, la reforestación es una práctica importante para eliminar el cambio climático.</p>
            </div>
            <div class="card">
         
                <h3>Mejora De La Calidad Del Aire</h3>
                <p>La fotosíntesis explica otro de los beneficios de la reforestación, ya que las plantas no sólo absorben el carbono, sino que también liberan oxígeno. Por esta razón, los bosques son conocidos como los pulmones de nuestro planeta. En consecuencia, cuantos más bosques tengamos, más puro será el aire que respiramos. Además, la reforestación es eficaz para evitar las tormentas de polvo, lo que contribuye a la pureza del aire.</p>
            </div>
            <div class="card">
                
                <h3>Mejora De La Biodiversidad</h3>
                <p>La variedad de ecosistemas dentro de los bosques es inmensa y uno de los más ricos se encuentra en los bosques tropicales. En particular, las selvas amazónicas cuentan con miles de especies de árboles y otras 50.000 plantas, además de abundante fauna. Las talas de bosques privan a la fauna de su hábitat natural y algunas especies sólo existen en zonas aisladas. No solo afecta a la fauna, también a las plantas, por eso la reforestación de especies nativas es esencial para preservar su población y su existencia.</p>
            </div>
            <div class="card blue-border">
               
                <h3>Mantenimiento De La Calidad Y El Ciclo Del Agua</h3>
                <p>Los árboles almacenan el agua de lluvia absorbiéndola con sus hojas y raíces. Asimismo, liberan humedad en la atmósfera mediante la transpiración; también ayudan a mantener un nivel de agua suficiente en las masas de agua locales. Como los árboles retienen la humedad y reducen las escorrentías, la reforestación también mejora la infiltración del agua y su calidad.</p>
            </div>
            <div class="card blue-border">
                <h3>Enriquecimiento De La Fertilidad Del Suelo</h3>
                <p>La reforestación contribuye a la salud del suelo por varias razones:

Es hábitat para los microorganismos del suelo que participan en la descomposición, potenciando su fertilidad.
Las hojas y ramas caídas forman materia orgánica.
Los sistemas de raíces fuertes mantienen la tierra en su sitio y evitan la erosión y los desprendimientos.
Al reducir las escorrentías, los árboles conservan los nutrientes en el suelo.</p>
            </div>
        </div>
           
        </div>
    </div>
</body>
</html>