<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<aside class="sidebar">
    <h1 class="sidebar-title">EduControl</h1>

    <nav class="menu">
        <a href="{{ route('admin.home') }}" class="menu-link">
            <i class="fa-solid fa-house"></i>
            <span>Inicio</span>
        </a>


        <!-- Crear nuevo usuario -->
        <a href="/admin/usuarios/create" class="menu-link create-user-btn">
            <i class="fa-solid fa-user-plus"></i>
            <span>Crear Usuario</span>
        </a>

        <a href="/admin/usuarios" class="menu-link">
            <i class="fa-solid fa-users"></i>
            <span>Usuarios</span>
        </a>

        <a href="/admin/grupos" class="menu-link">
            <i class="fa-solid fa-layer-group"></i>
            <span>Grupos</span>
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