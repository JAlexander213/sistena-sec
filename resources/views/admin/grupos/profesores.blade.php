<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Profesores del grupo</title>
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
                    Profesores — {{ $grupo->grado }}{{ $grupo->nombre }}
                </h2>

                <a href="{{ route('admin.grupos.index') }}" class="btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i> Volver
                </a>
            </div>
                <div class="card" style="margin-bottom:1.5rem;">
    <h3>Asignar profesor</h3>

    <form method="POST" action="{{ route('admin.grupos.profesores.store', $grupo) }}">
        @csrf

        <div class="form-grid">

            {{-- PROFESOR --}}
            <div class="form-group">
                <label>Profesor</label>
                <select name="profesor_id" required>
                    <option value="">Seleccione...</option>
                    @foreach ($profesores as $profesor)
                        <option value="{{ $profesor->id }}">
                            {{ $profesor->user->nombre }} {{ $profesor->user->apellido }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- MATERIA --}}
            <div class="form-group">
                <label>Materia ({{ $grupo->grado }})</label>
                <select name="materia_id" required>
                    <option value="">Seleccione...</option>
                    @foreach ($materias as $materia)
                        <option value="{{ $materia->id }}">
                            {{ $materia->nombre }}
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
                <h3>Profesores asignados</h3>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Profesor</th>
                                <th>Materia</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($asignaciones as $asignacion)
                                <tr>
                                    <td>
                                        {{ $asignacion->profesor->user->nombre }}
                                        {{ $asignacion->profesor->user->apellido }}
                                    </td>
                                    <td>
                                        {{ $asignacion->materia->nombre }}
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.grupos.profesores.destroy', ['grupo' => $grupo, 'profesor' => $asignacion->profesor, 'materia_id' => $asignacion->materia_id]) }}" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-primary" style="background:red;" onclick="return confirm('¿Estás seguro?')">Quitar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" style="text-align:center; padding:1.5rem;">
                                        No hay profesores asignados a este grupo
                                    </td>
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
