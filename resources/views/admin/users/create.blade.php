<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Crear usuario</title>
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

            <div class="topbar">
                <h2>Crear usuario</h2>
            </div>

            <div class="card">
                <h3>Información del usuario</h3>

                @if ($errors->any())
                <div style="background:#fee; padding:1rem; margin-bottom:1rem;">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf

                    {{-- TIPO DE USUARIO --}}
                    <div class="form-group">
                        <label>Tipo de usuario</label>
                        <select name="rol" id="rol" required onchange="change()">
                            <option value="">Seleccione...</option>
                            <option value="alumno">Alumno</option>
                            <option value="profesor">Profesor</option>
                            <option value="tutor">Tutor</option>
                        </select>
                    </div>

                    {{-- CAMPOS COMUNES --}}
                    <div class="form-grid">

                        <div class="form-group">
                            <label>Nombre</label>
                            <input type="text" name="nombre" required>
                        </div>

                        <div class="form-group">
                            <label>Apellido</label>
                            <input type="text" name="apellido" required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label>Contraseña</label>
                            <input type="password" name="password" required>
                        </div>

                        <div class="form-group">
                            <label>Año de nacimiento</label>
                            <input type="number" name="anio_nacimiento"
                                placeholder="Ej. 2004">
                        </div>

                    </div>

                    {{-- ALUMNO --}}
                    {{-- ALUMNO --}}
                    <div id="alumno-fields" class="hidden-section">

                        <h4 class="section-title">
                            <i class="fa-solid fa-user-graduate"></i> Datos del alumno
                        </h4>

                        <div class="form-grid">

                            <div class="form-group" style="grid-column: span 2;">
                                <label>Grupo</label>
                                <select name="grupo_id">
                                    <option value="">Seleccione grupo</option>

                                    @foreach ($grupos as $grupo)
                                    <option value="{{ $grupo->id }}">
                                        {{ $grupo->grado }}{{ $grupo->nombre }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group" style="grid-column: span 2;">
                                <label>Correo del tutor (padre/madre)</label>
                                <input type="email" name="tutor_gmail" placeholder="Ej. padre@example.com">
                            </div>

                        </div>
                    </div>


                    {{-- PROFESOR --}}
                    <div id="profesor-fields" class="hidden-section">

                        <h4 class="section-title">
                            <i class="fa-solid fa-chalkboard-user"></i> Datos del profesor
                        </h4>

                        <div class="form-grid">
                            <div class="form-group">
                                <label>Especialidad</label>
                                <input type="text" name="especialidad"
                                    placeholder="Ej. Matemáticas, Física">
                            </div>
                        </div>
                    </div>

                    {{-- TUTOR --}}
                    <div id="tutor-fields" class="hidden-section">

                        <h4 class="section-title">
                            <i class="fa-solid fa-users"></i> Datos del tutor
                        </h4>

                        <div class="form-grid">

                            <div class="form-group" style="grid-column: span 2;">
                                <label>Grupo asignado</label>
                                <select name="tutor_grupo_id">
                                    <option value="">Seleccione grupo</option>
                                    @foreach ($grupos as $grupo)
                                    <option value="{{ $grupo->id }}">
                                        {{ $grupo->grado }}{{ $grupo->nombre }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                        </div>
                    </div>

                    {{-- BOTÓN --}}
                    <div style="margin-top: 1.5rem;">
                        <button class="btn-primary">
                            <i class="fa-solid fa-save"></i> Guardar usuario
                        </button>
                    </div>

                </form>
            </div>

        </main>
    </div>

    {{-- TOAST --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if(session('success'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: {
                !!json_encode(session('success')) !!
            },
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
        @endif

        function change() {
            const rol = document.getElementById('rol').value;

            document.getElementById('alumno-fields').style.display =
                rol === 'alumno' ? 'block' : 'none';

            document.getElementById('profesor-fields').style.display =
                rol === 'profesor' ? 'block' : 'none';

            document.getElementById('tutor-fields').style.display =
                rol === 'tutor' ? 'block' : 'none';
        }
    </script>

</body>

</html>