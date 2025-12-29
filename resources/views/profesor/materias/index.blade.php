<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis materias</title>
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
            <h2>Mis materias</h2>
        </div>

        <div class="card">
            <h3>Materias asignadas</h3>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Materia</th>
                            <th>Grado</th>
                            <th>Grupo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($materias as $materia)
                            <tr>
                                <td>{{ $materia->nombre }}</td>
                                <td>{{ $materia->pivot->grado }}</td>
                                <td>{{ $materia->pivot->grupo_id }}</td>
                                <td>
                                    <a class="btn-edit"
                                       href="{{ route('profesor.materias.alumnos', [$materia->id, $materia->pivot->grupo_id]) }}">
                                        Ver alumnos
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">No tienes materias asignadas.</td>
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
