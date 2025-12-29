<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Mis Alumnos - Panel Profesor</title>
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
            <h2>Mis Alumnos</h2>
        </div>

        <div class="card">
            <h3>Alumnos asignados</h3>

            @forelse ($materias as $materia)
                @foreach ($materia->grupos as $grupo)
                    <div class="section-title">
                        <h4>{{ $materia->nombre }} - Grupo {{ $grupo->nombre }}</h4>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Apellido</th>
                                    <th>Email</th>
                                    <th>Grado</th>
                                    <th>Grupo</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($grupo->alumnos as $alumno)
                                    <tr>
                                        <td>{{ $alumno->user->nombre }}</td>
                                        <td>{{ $alumno->user->apellido }}</td>
                                        <td>{{ $alumno->user->email }}</td>
                                        <td>{{ $grupo->grado }}</td>
                                        <td>{{ $grupo->nombre }}</td>
                                        <td>
                                            <a href="{{ route('profesor.calificaciones', ['materia' => $materia->id, 'grupo' => $grupo->id, 'alumno' => $alumno->id]) }}" class="btn-primary">Gestionar</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">No hay alumnos en este grupo.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endforeach
            @empty
                <p>No tienes materias asignadas.</p>
            @endforelse

        </div>

    </main>
</div>

</body>
</html>