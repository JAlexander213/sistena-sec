<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EduControl | Iniciar sesión</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- FontAwesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #020617;
        }

        /* CONTENEDOR GENERAL */
        .login-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* LADO FORM */
        .login-form {
            flex: 1;
            background: linear-gradient(135deg, #020617, #0f172a);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4rem;
        }

        .form-content {
            width: 100%;
            max-width: 420px;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-title {
            text-align: left;
            margin-bottom: 2.5rem;
        }

        .form-title h1 {
            font-size: 2.4rem;
            color: #e0f2fe;
        }

        .form-title p {
            font-size: 1rem;
            color: #94a3b8;
            margin-top: 0.3rem;
        }

        /* CAMPOS */
        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.45rem;
            font-size: 0.9rem;
            color: #cbd5f5;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #64748b;
        }

        input {
            width: 100%;
            padding: 0.85rem 0.9rem 0.85rem 2.7rem;
            border-radius: 0.65rem;
            border: none;
            outline: none;
            background: rgba(255, 255, 255, 0.08);
            color: #e5e7eb;
            font-size: 0.95rem;
            transition: 0.25s;
        }

        input::placeholder {
            color: #94a3b8;
        }

        input:focus {
            background: rgba(255, 255, 255, 0.12);
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.45);
        }

        /* ERRORES */
        .error {
            margin-top: 0.4rem;
            font-size: 0.8rem;
            color: #fca5a5;
        }

        /* REMEMBER */
        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: #cbd5f5;
            margin-bottom: 1.8rem;
        }

        /* BOTON */
        .btn-login {
            width: 100%;
            padding: 0.9rem;
            border: none;
            border-radius: 0.7rem;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.25s;
            font-size: 0.95rem;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(37,99,235,0.45);
        }

        /* FOOTER */
        .form-footer {
            margin-top: 1.6rem;
            font-size: 0.85rem;
        }

        .form-footer a {
            color: #93c5fd;
            text-decoration: none;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        /* STATUS */
        .status {
            background: rgba(34,197,94,0.15);
            color: #86efac;
            padding: 0.6rem;
            border-radius: 0.5rem;
            margin-bottom: 1.4rem;
            font-size: 0.85rem;
        }

        /* LADO IMAGEN */
        .login-image {
            flex: 1;
            background: url('https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=1400&q=80')
                        center/cover no-repeat;
            position: relative;
        }

        .login-image::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to left,
                rgba(2,6,23,0.35),
                rgba(2,6,23,0.9)
            );
        }

        .image-text {
            position: absolute;
            bottom: 3rem;
            left: 3rem;
            color: #e0f2fe;
            z-index: 1;
            max-width: 420px;
        }

        .image-text h2 {
            font-size: 2.3rem;
            margin-bottom: 0.6rem;
        }

        .image-text p {
            font-size: 1rem;
            color: #cbd5f5;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .login-image {
                display: none;
            }

            .login-form {
                flex: 1;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <!-- FORM -->
    <div class="login-form">
        <div class="form-content">

            @if (session('status')) {{-- Si hay un mensaje de sesion --}}
                <div class="status">{{ session('status') }}</div>
            @endif

            <div class="form-title">
                <h1>EduControl</h1>
                <p>Acceso al sistema escolar</p>
            </div>

            <form method="POST" action="{{ route('login') }}"> {{-- sirve para enviar el formulario --}}
                @csrf <!-- Token de seguridad -->

                <div class="form-group">
                    <label>Email</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email"
                               value="{{ old('email') }}" 
                               required autofocus
                               placeholder="correo@escuela.com">
                    </div>
                    @error('email') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Contraseña</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password"
                               required placeholder="••••••••">
                    </div>
                    @error('password') <div class="error">{{ $message }}</div> @enderror
                </div>


                <button class="btn-login">Iniciar sesión</button>

                @if (Route::has('password.forgot'))
                    <div class="form-footer">
                        <a href="{{ route('password.forgot') }}">¿Olvidaste tu contraseña?</a>
                    </div>
                @endif
            </form>

        </div>
    </div>

    <!-- IMAGEN -->
    <div class="login-image">
        <div class="image-text">
            <h2>Gestión Escolar Inteligente</h2>
            <p>Administra alumnos, profesores y calificaciones desde un solo lugar.</p>
        </div>
    </div>

</div>

</body>
</html>
