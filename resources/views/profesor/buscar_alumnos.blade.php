<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscar Alumnos</title>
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
            <h2>Buscar Alumnos</h2>
        </div>

        <div class="card">
            <h3>Buscar alumnos por nombre</h3>

            <form method="GET" action="{{ route('profesor.buscar.alumnos') }}">
                <div class="form-group">
                    <label for="search">Nombre o Apellido:</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Ingrese nombre o apellido">
                </div>
                <button type="submit" class="btn-primary">Buscar</button>
            </form>

            @if(request('search'))
                <div class="table-container" style="margin-top: 2rem;">
                    <table>
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Email</th>
                                <th>Grado</th>
                                <th>Grupo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($alumnos as $alumno)
                                <tr>
                                    <td>{{ $alumno->user->nombre }}</td>
                                    <td>{{ $alumno->user->apellido }}</td>
                                    <td>{{ $alumno->user->email }}</td>
                                    <td>{{ $alumno->grado ?? 'N/A' }}</td>
                                    <td>{{ $alumno->grupo ?? 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">No se encontraron alumnos.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

        </div>

    </main>
</div>

</body>
</html>