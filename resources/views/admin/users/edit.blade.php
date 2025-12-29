<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar usuario</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- ESTILOS DEL PANEL --}}
    @include('admin.partials.styles')
</head>

<body>

<div class="admin-layout">

    {{-- SIDEBAR --}}
    @include('admin.partials.panel')

    {{-- CONTENIDO --}}
    <main class="main-content">

        <div class="topbar">
            <h2>Editar usuario</h2>
        </div>

        <div class="card">
            <h3>Información del usuario</h3>

            {{-- ERRORES --}}
            @if ($errors->any())
                <div style="background:#fee; padding:1rem; margin-bottom:1rem; border-radius:.6rem;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li style="color:#b91c1c;">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                @csrf
                @method('PUT')

                <div class="form-grid">

                    {{-- NOMBRE --}}
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre"
                               value="{{ old('nombre', $user->nombre) }}">
                    </div>

                    {{-- APELLIDO --}}
                    <div class="form-group">
                        <label>Apellido</label>
                        <input type="text" name="apellido"
                               value="{{ old('apellido', $user->apellido) }}">
                    </div>

                    {{-- EMAIL --}}
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email"
                               value="{{ old('email', $user->email) }}">
                    </div>

                    {{-- PASSWORD --}}
                    <div class="form-group">
                        <label>Nueva contraseña (opcional)</label>
                        <input type="password" name="password"
                               placeholder="Dejar vacío si no se cambia">
                    </div>

                    {{-- ROL --}}
                    <div class="form-group">
                        <label>Rol</label>
                        <select name="rol">
                            <option value="admin" {{ $user->rol === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="profesor" {{ $user->rol === 'profesor' ? 'selected' : '' }}>Profesor</option>
                            <option value="alumno" {{ $user->rol === 'alumno' ? 'selected' : '' }}>Alumno</option>
                            <option value="tutor" {{ $user->rol === 'tutor' ? 'selected' : '' }}>Tutor</option>
                        </select>
                    </div>

                    {{-- AÑO NACIMIENTO --}}
                    <div class="form-group">
                        <label>Año de nacimiento</label>
                        <input type="number" name="anio_nacimiento"
                               value="{{ old('anio_nacimiento', $user->anio_nacimiento) }}"
                               placeholder="Ej. 2004">
                    </div>

                </div>

                {{-- BOTÓN --}}
                <div style="margin-top:1.5rem;">
                    <button class="btn-primary">
                        <i class="fa-solid fa-save"></i> Guardar cambios
                    </button>
                </div>

            </form>
        </div>

    </main>
</div>

{{-- SWEETALERT --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: {!! json_encode(session('success')) !!},
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    @endif
</script>

</body>
</html>
