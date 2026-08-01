<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de Control de Calificaciones</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-gold: #b8860b;
            --light-gold: #ecce22;
            --dark-bg: #1e1e2f;
            --accent-gold: #ffd700;
            --text-gray: #555;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
            overflow-x: hidden;
        }

        header {
            position: fixed; 
            width: 100%;
            top: 0;
            left: 0;
            background: rgba(30, 30, 47, 0.9);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.2rem 5%;
            z-index: 1000;
        }

        header h1 {
            font-size: 1.6rem;
            font-weight: 800;
            background: linear-gradient(90deg, var(--primary-gold), var(--light-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-transform: uppercase;
            letter-spacing: -0.5px;
        }

        nav a {
            margin-left: 2rem;
            font-weight: 600;
            color: var(--white);
            position: relative;
            padding: 5px 0;
            transition: 0.3s;
            text-decoration: none;
        }

        nav a:hover {
            color: var(--accent-gold);
        }

        nav a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: var(--accent-gold);
            left: 0;
            bottom: 0;
            transition: width 0.3s ease;
        }

        nav a:hover::after {
            width: 100%;
        }

        .hero {
            position: relative;
            background: url('/img/bicentenario_img.jpg') center/cover no-repeat fixed;
            height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 0 20px;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.6), rgba(30,30,47,0.8));
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 900px;
            animation: fadeInScale 1s ease-out;
        }

        .hero h2 {
            font-size: clamp(2rem, 5vw, 4rem);
            line-height: 1.1;
            margin-bottom: 1.5rem;
            font-weight: 800;
            text-shadow: 2px 4px 10px rgba(0,0,0,0.3);
            background: linear-gradient(135deg, #fff 30%, var(--accent-gold) 100%);
            -webkit-background-clip: text; /* Sirve para que se vea el gradiente */
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            font-size: 1.25rem;
            opacity: 0.9;
            margin: 0 auto 2.5rem;
            max-width: 650px;
            text-align: center;
        }

        @keyframes fadeInScale {
            0% { opacity: 0; transform: scale(0.95) translateY(20px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }

        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 5rem 2rem;
        }

        .section-title {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(120deg, var(--primary-gold), var(--light-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: var(--primary-gold);
            margin: 10px auto;
            border-radius: 2px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2.5rem;
        }

        .card {
            background: var(--white);
            border-radius: 1.5rem;
            padding: 2.5rem;
            border: 1px solid rgba(0,0,0,0.05);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-gold);
        }

        .card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--dark-bg);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card p {
            color: var(--text-gray);
            text-align: left; 
            font-size: 1rem;
        }

        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 4rem;
            margin-top: 8rem;
            padding: 4rem;
            background: white;
            border-radius: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }

        .info-text {
            text-align: left;
        }

        .info-text h3 {
            font-size: 2rem;
            color: var(--dark-bg);
            margin-bottom: 1.5rem;
        }

        .info-text ul {
            list-style: none;
            margin: 1.5rem 0;
        }

        .info-text ul li {
            margin-bottom: 1rem;
            padding-left: 1.8rem;
            position: relative;
            color: var(--text-gray);
        }

        .info-text ul li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--primary-gold);
            font-weight: bold;
        }

        .info-image img {
            width: 100%;
            border-radius: 1.5rem;
            transform: perspective(1000px) rotateY(-5deg);
            box-shadow: 20px 20px 40px rgba(0,0,0,0.1);
            transition: 0.5s;
        }

        .info-image img:hover {
            transform: translate(0, -15px); 
        }

        .btn {
            display: inline-block;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            background: linear-gradient(135deg, var(--primary-gold), var(--light-gold));
            color: white;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
            box-shadow: 0 10px 20px rgba(184, 134, 11, 0.3);
            transition: 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 25px rgba(184, 134, 11, 0.4);
            color: white;
        }

        footer {
            background: var(--dark-bg);
            color: #888;
            text-align: center;
            padding: 4rem 2rem;
            margin-top: 6rem;
        }

        body.dark-mode {
            background-color: #0f0f17;
            color: #eee;
        }

        body.dark-mode .card, 
        body.dark-mode .info-section {
            background: #1a1a2e;
            border-color: rgba(255,255,255,0.05);
        }

        body.dark-mode .card p, 
        body.dark-mode .info-text ul li {
            color: #bbb;
        }

        body.dark-mode .info-text h3 {
            color: white;
        }

        @media(max-width: 992px) {
            .info-section {
                grid-template-columns: 1fr;
                padding: 2rem;
                text-align: center;
            }
            .info-text { text-align: center; }
            .info-image { order: -1; }
        }

        @media(max-width: 768px) {
            header { padding: 1rem; }
            nav a { margin-left: 0.8rem; font-size: 0.85rem; }
        }
    </style>
</head>

<body class="{{ session('dark_mode') ? 'dark-mode' : '' }}">

    <header>
        <h1>GCO</h1>
        @if (Route::has('login'))
        <nav>
            @auth
                @php
                    $user = Auth::user();
                    $route = match($user->rol) {
                        'admin' => route('admin.home'),
                        'profesor' => route('profesor.index'),
                        'alumno' => route('alumno.home'),
                        default => route('dashboard'),
                    };
                @endphp
                <a href="{{ $route }}">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Iniciar sesión</a>
            @endauth
        </nav>
        @endif
    </header>

    <section class="hero">
        <div class="hero-content">
            <h2>Escuela Bicentenario de la Independencia de México</h2>
            <p>Innovación y excelencia en la gestión académica. Una plataforma integral diseñada para potenciar el éxito educativo de nuestra comunidad.</p>
            @guest
                <a href="{{ route('login') }}" class="btn">Empezar ahora</a>
            @endguest
        </div>
    </section>

    <main>
        <div class="section-title">
            <h1 style = "color: var(--primary-gold); font-weight: bold; text-shadow: 2px 4px 10px rgba(0,0,0,0.3); Margin-bottom: 3rem;">Gestion de Calificaciones Online</h1>
            <h2>Funciones Principales</h2>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Gestión de Usuarios</h3>
                <p>Administra perfiles de alumnos, profesores y administradores, controlando permisos y accesos de manera sencilla y centralizada.</p>
            </div>
            <div class="card">
                <h3>Registro de Calificaciones</h3>
                <p>Los profesores pueden agregar, modificar y consultar calificaciones en tiempo real con total transparencia y seguridad.</p>
            </div>
            <div class="card">
                <h3>Reportes y Estadísticas</h3>
                <p>Genera reportes detallados por materia o grupo. Analiza el rendimiento académico con herramientas visuales modernas.</p>
            </div>
            <div class="card">
                <h3>Seguridad y Respaldo</h3>
                <p>Tu información está protegida. Contamos con protocolos de encriptación y copias de seguridad automáticas diarias.</p>
            </div>
            <div class="card">
                <h3>Comunicación Interna</h3>
                <p>Fortalece el vínculo educativo. Notificaciones directas para avisos importantes, reuniones y eventos escolares.</p>
            </div>

        </div>

        <div class="info-section">
            <div class="info-text">
                <h3>Optimizado para la Educación</h3>
                <p>Nuestro sistema ha sido diseñado escuchando a docentes y directivos para simplificar las tareas administrativas diarias.</p>
                <ul>
                    <li>Interfaz intuitiva adaptada a móviles y tablets.</li>
                    <li>Acceso seguro 24/7 desde cualquier parte del mundo.</li>
                    <li>Historial académico digital de por vida.</li>
                    <li>Soporte técnico dedicado.</li>
                </ul>
            </div>
            <div class="info-image">
                <img src="/img/gco.png" alt="GCO">
            </div>
        </div>
    </main>

    <footer>
        <p style="color: #fff; margin-bottom: 1rem; font-weight: bold;">EduControl - Sistema de Gestión Escolar</p>
        &copy; {{ date('Y') }} Escuela Bicentenario de la Independencia de México Número 1049.<br>
        Desarrollado para la excelencia académica.
    </footer>

</body>
</html>