<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<aside class="sidebar">
    <h1 class="sidebar-title">EduControl</h1>

    <nav class="menu">
        <a href="{{ route('profesor.home') }}" class="menu-link">
            <i class="fa-solid fa-house"></i>
            <span>Inicio</span>
        </a>

        <a href="{{ route('profesor.alumnos') }}" class="menu-link">
            <i class="fa-solid fa-users"></i>
            <span>Alumnos</span>
        </a>

        <a href="{{ route('profesor.materias.index') }}" class="menu-link">
            <i class="fa-solid fa-book"></i>
            <span>Mis Materias</span>
        </a>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="menu-link logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Cerrar sesión</span>
            </button>
        </form>

    </nav>
</aside>