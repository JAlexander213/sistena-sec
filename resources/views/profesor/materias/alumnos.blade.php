<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alumnos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @include('admin.partials.styles')
</head>

<body>

<div class="admin-layout">

    {{-- SIDEBAR --}}
    @include('profesor.partials.panel')

    {{-- CONTENIDO --}}
    <main class="main-content">

        <div class="topbar">
            <h2>
                {{ $materia->nombre }} – {{ $grupo->nombre ?? $grupo->id }}
            </h2>
        </div>

        <div class="card">

            <h3>Alumnos del grupo</h3>

            {{-- BUSCADOR --}}
            <form method="GET" style="margin-bottom: 1.5rem;">
                <div class="form-grid">
                    <div class="form-group">
                        <input type="text"
                               name="search"
                               placeholder="Buscar por nombre o apellido"
                               value="{{ request('search') }}">
                    </div>
                </div>
            </form>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Email</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($alumnos as $alumno)
                            <tr>
                                <td>{{ $alumno->user->nombre }}</td>
                                <td>{{ $alumno->user->apellido }}</td>
                                <td>{{ $alumno->user->email }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">No hay alumnos.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </main>
</div>

</body>
</html>
