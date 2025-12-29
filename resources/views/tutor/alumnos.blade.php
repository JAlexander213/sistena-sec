<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Alumnos de {{ $grado }} {{ $grupo }} - Panel Tutor</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @include('admin.partials.styles')
</head>

<body>

<div class="admin-layout">

    {{-- SIDEBAR --}}
    @include('tutor.partials.panel')

    {{-- CONTENIDO --}}
    <main class="main-content">

        <div class="topbar">
            <h2>Alumnos de {{ $grado }} {{ $grupo }}</h2>
        </div>

        <div class="card">
            <h3>Alumnos de {{ $grado }} {{ $grupo }}</h3>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Email</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($alumnos as $alumno)
                            <tr>
                                <td>{{ $alumno->user->nombre }}</td>
                                <td>{{ $alumno->user->apellido }}</td>
                                <td>{{ $alumno->user->email }}</td>
                                <td>
                                    <a href="{{ route('tutor.boleta', $alumno) }}" class="btn-primary">Ver Boleta</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">No hay alumnos en tu grupo.</td>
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