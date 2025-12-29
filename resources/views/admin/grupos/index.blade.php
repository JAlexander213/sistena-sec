<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Grupos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Font Awesome --}}
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Estilos del panel --}}
    @include('admin.partials.styles')
</head>

<body>

    <div class="admin-layout">

        {{-- SIDEBAR --}}
        @include('admin.partials.panel')

        {{-- CONTENIDO --}}
        <main class="main-content">

            <div class="topbar">
                <h2>Grupos</h2>

                <a href="{{ route('admin.grupos.create') }}" class="btn-primary">
                    <i class="fa-solid fa-plus"></i> Nuevo grupo
                </a>
            </div>

            <div class="card">
                <h3>Listado de grupos</h3>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Grupo</th>
                                <th>Grado</th>
                                <th>Profesores</th>
                                <th>Tutor</th>
                                <th>Accion</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($grupos as $grupo)
                            <tr>
                                <td>{{ $grupo->grado }}{{ $grupo->nombre }}</td>
                                <td>{{ $grupo->grado }}</td>
                                <td>
                                    <a href="{{ route('admin.grupos.profesores', $grupo->id) }}"
                                        class="btn-view">
                                        Ver profesores
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('admin.grupos.tutores', $grupo->id) }}"
                                        class="btn-view">
                                        Ver tutor
                                    </a>
                                </td>
                                <td>
                                    <form action="{{ route('admin.grupos.destroy', $grupo->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-btn"
                                            onclick="return confirm('¿Estás seguro de que deseas eliminar este grupo?');">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" style="text-align:center; padding:1.5rem;">
                                    No hay grupos registrados
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINACIÓN --}}
                <div style="margin-top: 1.2rem;">
                    {{ $grupos->links() }}
                </div>

            </div>

        </main>
    </div>

</body>

</html>