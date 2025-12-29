<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restablecer Contraseña - EduControl</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .form-group {
            margin-bottom: 1.2rem;
        }

        label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #1e3a8a;
            margin-bottom: 0.3rem;
            display: block;
        }

        input,
        select {
            width: 100%;
            padding: 0.65rem;
            border-radius: 0.5rem;
            border: 1px solid #cbd5e1;
            font-size: 0.95rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .hidden-section {
            display: none;
            margin-top: 1.5rem;
        }

        .section-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.8rem;
            color: #1e40af;
        }

        .btn-primary {
            display: inline-block;
            background: #2563eb;
            color: white;
            font-size: 0.95rem;
            padding: 0.5rem 1.4rem;
            border-radius: 0.6rem;
            border: none;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #334155;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* =======================
               LAYOUT GENERAL
            ======================= */
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #0f172a, #020617);
            padding: 1.5rem 1rem;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 25px rgba(0, 0, 0, 0.15);
        }

        /* Título */
        .sidebar-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #e0f2fe;
            margin-bottom: 2rem;
            text-align: center;
            letter-spacing: 0.5px;
        }

        /* Menú */
        .menu {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        /* Links del menú */
        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.75rem 1rem;
            border-radius: 0.7rem;
            color: #cbd5f5;
            font-size: 0.95rem;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.25s, color 0.25s, transform 0.2s;
        }

        /* Iconos */
        .menu-link i {
            width: 20px;
            text-align: center;
            font-size: 1rem;
        }

        /* Hover */
        .menu-link:hover {
            background: rgba(59, 130, 246, 0.18);
            color: #ffffff;
            transform: translateX(6px);
        }

        /* ACTIVO (opcional) */
        .menu-link.active {
            background: rgba(59, 130, 246, 0.35);
            color: #ffffff;
        }

        /* LOGOUT */
        .logout-form {
            margin-top: 1.5rem;
        }

        .logout-btn {
            background: none;
            border: none;
            cursor: pointer;
            width: 100%;
            text-align: left;
            color: #fca5a5;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.2);
            color: #fecaca;
        }


        /* =======================
               CONTENIDO
            ======================= */
        .main-content {
            flex: 1;
            padding: 2rem;
        }

        /* Header */
        .topbar {
            background: white;
            padding: 1.2rem 1.5rem;
            border-radius: 0.9rem;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e3a8a;
        }

        /* =======================
               CARD
            ======================= */
        .card {
            background: white;
            border-radius: 1rem;
            padding: 1.8rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
        }

        .card h3 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #1e3a8a;
        }

        /* =======================
               TABLA
            ======================= */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        thead {
            background: #e6eefc;
        }

        th,
        td {
            padding: 0.9rem;
            text-align: left;
            font-size: 0.95rem;
        }

        th {
            color: #1e3a8a;
            font-weight: 600;
        }

        tbody tr:nth-child(even) {
            background: #f8faff;
        }

        tbody tr:hover {
            background: #dbe8ff;
        }

        /* =======================
               BOTONES
            ======================= */
        .btn-edit {
            background: #2563eb;
            color: white;
            padding: 0.4rem 0.9rem;
            border-radius: 0.5rem;
            font-size: 0.85rem;
            font-weight: 600;
            transition: background 0.2s, transform 0.2s;
        }

        .btn-edit:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .delete-btn {
            background: #dc2626;
            color: white;
            padding: 0.4rem 0.9rem;
            border-radius: 0.5rem;
            font-size: 0.85rem;
            font-weight: 600;
            margin: 10px;
            border: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }

        .btn-view {
            background: #10b981;
            color: white;
            padding: 0.4rem 0.9rem;
            border-radius: 0.5rem;
            font-size: 0.85rem;
            font-weight: 600;
            transition: background 0.2s, transform 0.2s;
        }

        .btn-view:hover {
            background: #059669;
        }

        .contenedor-btn {
            display: flex;
            align-items: center;
        }

    /* =======================
           PAGINACIÓN
        ======================= */
    .pagination {
        display: flex;
        justify-content: center;
        margin-top: 1rem;
    }

    .pagination li {
        list-style: none;
        margin: 0 2px;
    }

    .pagination li a,
    .pagination li span {
        display: inline-block;
        padding: 0.5rem 0.75rem;
        border: 1px solid #cbd5e1;
        border-radius: 0.375rem;
        background: white;
        color: #475569;
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        transition: background 0.2s, color 0.2s, border-color 0.2s;
    }

    .pagination li a:hover,
    .pagination li.active span {
        background: #2563eb;
        color: white;
        border-color: #2563eb;
    }

    .pagination li.disabled span {
        background: #f1f5f9;
        color: #94a3b8;
        border-color: #e2e8f0;
        cursor: not-allowed;
    }

    /* Estilos específicos para auth */
    body {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        background: #f5f7fb;
    }
    .auth-container {
        width: 100%;
        max-width: 400px;
    }
    .logo h1 {
        color: #1e3a8a;
        text-align: center;
        margin-bottom: 0.5rem;
        font-size: 2rem;
        font-weight: 700;
    }
    .logo p {
        color: #64748b;
        text-align: center;
        margin-bottom: 2rem;
    }
    .back-link {
        text-align: center;
        margin-top: 1rem;
    }
    .back-link a {
        color: #2563eb;
        text-decoration: none;
    }
    .back-link a:hover {
        text-decoration: underline;
    }
    input[readonly] {
        background: #f8fafc;
        color: #64748b;
    }
    .info {
        background: #dbeafe;
        color: #1e40af;
        padding: 0.75rem;
        border-radius: 0.5rem;
        margin-bottom: 1rem;
        text-align: center;
        border: 1px solid #bfdbfe;
    }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="card">
            <div class="logo">
                <h1>EduControl</h1>
                <p>Restablece tu contraseña</p>
            </div>

            @if($errors->any())
                <div style="color: #dc2626; margin-bottom: 1rem;">
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.store') }}">
                @csrf

                <input type="hidden" name="email" value="{{ session('reset_email') }}">
                <input type="hidden" name="code" value="{{ session('reset_code') }}">

                <div class="form-group">
                    <label for="password">Nueva contraseña</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmar contraseña</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>

                <button type="submit" class="btn-primary" style="width: 100%;">
                    <i class="fas fa-save"></i> Restablecer Contraseña
                </button>
            </form>

            <div class="back-link">
                <a href="{{ route('password.forgot') }}">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
    </div>
</body>
</html>
