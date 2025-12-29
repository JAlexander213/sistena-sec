<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Crear grupo</title>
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
            <h2>Crear grupo</h2>
        </div>

        <div class="card">
            <h3>Información del grupo</h3>

            <form method="POST" action="{{ route('admin.grupos.store') }}">
                @csrf

                <div class="form-grid">

                    {{-- NOMBRE --}}  <!-- se pone  {{-- NOMBRE --}} porque es un comentario en Blade -->
                    <div class="form-group">
                        <label>Nombre del grupo</label>
                        <input type="text" name="nombre" placeholder="Ej. A, B, C, D" required>
                    </div>

                    {{-- GRADO --}}
                    <div class="form-group">
                        <label>Grado</label>
                        <input type="number" name="grado" placeholder="Ej. 1, 2, 3" required>
                    </div>

                </div>

                {{-- BOTÓN --}}
                <div style="margin-top: 1.5rem;">
                    <button class="btn-primary">
                        <i class="fa-solid fa-save"></i> Guardar grupo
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
            title: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    @endif
</script>

</body>
</html>
