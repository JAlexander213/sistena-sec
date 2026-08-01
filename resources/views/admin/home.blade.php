<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Inicio - Panel Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @include('admin.partials.styles')
</head>

<body>

<div class="admin-layout">

    {{-- SIDEBAR --}}
    @include('admin.partials.panel')

    {{-- CONTENIDO --}}
    <main class="main-content">

        {{-- TOPBAR --}}
        <div class="topbar">
            <h2>Inicio</h2>
        </div>

        {{-- CARD USUARIO --}}
        <div class="card" style="margin-bottom: 2rem;">
            <h3>Información del usuario</h3>

            <p><strong>Nombre:</strong> {{ auth()->user()->nombre }}</p> {{--auth para obtener informacion del usuario logueado --}}
            <p><strong>Apellido:</strong> {{ auth()->user()->apellido }}</p>
            <p><strong>Rol:</strong> {{ ucfirst(auth()->user()->rol) }}</p>
            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
        </div>

        {{-- CARD ACTIVIDAD RECIENTE --}}
        <div class="card">
            <h3>Actividad reciente</h3>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Actividad</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($activities as $activity)
                            <tr>
                                <td>
                                    {{ $activity->user->nombre }}
                                    {{ $activity->user->apellido }}
                                </td>
                                <td>{{ $activity->action }}</td>  {{--diffForHumans() sirve para mostrar tiempo relativo--}}
                                <td>{{ $activity->created_at->diffForHumans() }}</td>  {{-- Muestra tiempo relativo --}}
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">No hay actividad reciente.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 1rem;">
                <a href="{{ route('admin.activities.index') }}"
                   class="btn-edit">
                    Ver todas las actividades
                </a>
            </div>
        </div>

    </main>
</div>

</body>
</html>
