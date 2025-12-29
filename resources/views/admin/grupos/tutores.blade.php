<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Tutores del grupo</title>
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
                <h2>
                    Tutores — {{ $grupo->grado }}{{ $grupo->nombre }}
                </h2>

                <a href="{{ route('admin.grupos.index') }}" class="btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i> Volver
                </a>
            </div>
                <div class="card" style="margin-bottom:1.5rem;">
    <h3>Asignar tutor</h3>

    <form method="POST" action="{{ route('admin.grupos.tutores.store', $grupo) }}">
        @csrf

        <div class="form-grid">

            {{-- TUTOR --}}
            <div class="form-group">
                <label>Tutor</label>
                <select name="tutor_id" required>
                    <option value="">Seleccione...</option>
                    @foreach ($tutores as $tutor)
                        <option value="{{ $tutor->id }}">
                            {{ $tutor->user->nombre }} {{ $tutor->user->apellido }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <button class="btn-primary">
            <i class="fa-solid fa-plus"></i> Asignar
        </button>
    </form>
</div>

            <div class="card">
                <h3>Tutor asignado</h3>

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
                            @if($tutorActual)
                                <tr>
                                    <td>{{ $tutorActual->user->nombre }}</td>
                                    <td>{{ $tutorActual->user->apellido }}</td>
                                    <td>{{ $tutorActual->user->email }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.grupos.tutores.destroy', $grupo) }}" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-primary" style="background:red;" onclick="return confirm('¿Estás seguro?')">Quitar</button>
                                        </form>
                                    </td>
                                </tr>
                            @else
                                <tr>
                                    <td colspan="4" style="text-align:center; padding:1.5rem;">
                                        No hay tutor asignado a este grupo
                                    </td>
                                </tr>
                            @endif
                    </table>
                </div>

            </div>

        </main>
    </div>

</body>

</html>
