<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel de Administración - Usuarios</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @include('admin.partials.styles')

    <style>
        .filters {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .filters .form-group {
            margin: 0;
        }

        .filters input, .filters select {
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        .btn-search {
            display: inline-block;
            margin-top: 1.5rem;
            margin-left: 1rem;
            background: #007bff;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .btn-search:hover {
            background: #0056b3;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th, td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #f8f9fa;
            font-weight: 600;
        }

        .btn-edit {
            background: #28a745;
            color: white;
            padding: 0.3rem 0.6rem;
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.8rem;
        }

        .btn-edit:hover {
            background: #218838;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.3rem 0.6rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .delete-btn:hover {
            background: #c82333;
        }
        .pagination {
           position: relative;
              margin-top: 1rem;
            text-align: center;
        }
        .pagination a {
            color: #007bff;
            text-decoration: none;
        }
        .pagination a:hover {
            text-decoration: underline;
        }
        .pagination .current {
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="admin-layout">

        @include('admin.partials.panel')

        <main class="main-content">

            <div class="topbar">
                <h2>Usuarios</h2>
                <a href="{{ route('admin.users.create') }}" class="btn-primary">
                    <i class="fas fa-plus"></i> Crear Usuario
                </a>
            </div>

            <div class="card">
                <h3>Listado de usuarios</h3>

                <!-- Filtros y búsqueda -->
                <form method="GET" class="filters">
                    <div class="form-group">
                        <label for="rol">Filtrar por Rol:</label>
                        <select name="rol" id="rol">
                            <option value="">Todos</option>
                            <option value="profesor" {{ request('rol') == 'profesor' ? 'selected' : '' }}>Profesor</option> <!-- request se utiliza para obtener el valor del parámetro 'rol' en la URL -->
                            <option value="alumno" {{ request('rol') == 'alumno' ? 'selected' : '' }}>Alumno</option>
                            <option value="tutor" {{ request('rol') == 'tutor' ? 'selected' : '' }}>Tutor</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="search">Buscar por Nombre:</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Nombre o apellido">
                    </div>
                    <button type="submit" class="btn-search">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                </form>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->nombre }}</td>
                                <td>{{ $user->apellido }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ ucfirst($user->rol) }}</td>
                                <td>
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn-edit">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-btn" onclick="return confirm('¿Estás seguro de que deseas eliminar este usuario?')">
                                            <i class="fas fa-trash"></i> Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" style="text-align: center;">No se encontraron usuarios.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    {{ $users->appends(request()->query())->links() }}
                </div>

            </div>

        </main>
    </div>

</body>

</html>