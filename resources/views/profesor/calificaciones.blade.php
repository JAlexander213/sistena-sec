<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calificaciones</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Reset y fuentes */
        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 40px;
            background-color: #fff;
            color: #333;
            line-height: 1.4;
        }

        /* Contenedor principal para control de ancho en pantalla */
        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* Encabezado elegante */
        .header {
            display: flex;
            align-items: center;
            border-bottom: 2px solid #1a3a5a;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .logo {
            width: 100px;
            height: 100px;
            border: 2px solid #1a3a5a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            border-radius: 50px;
            margin-right: 20px;
        }

        .header-text {
            flex-grow: 1;
        }

        .title {
            font-size: 18px;
            font-weight: 700;
            color: #1a3a5a;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .subtitle {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }

        /* Información del alumno en grid */
        .student-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            background-color: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
        }

        .student-info h2 {
            grid-column: span 2;
            margin: 0 0 10px 0;
            font-size: 16px;
            color: #1a3a5a;
            text-transform: uppercase;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 5px;
        }

        .info-item {
            font-size: 14px;
        }

        .info-label {
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            font-size: 12px;
        }

        /* Tabla moderna */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th {
            background-color: #1a3a5a;
            color: white;
            text-align: left;
            padding: 12px 15px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        tr:nth-child(even) {
            background-color: #fcfcfc;
        }

        .text-center {
            text-align: center;
        }

        /* Estado reprobado sutil */
        .failed {
            color: #be123c;
            font-weight: 600;
        }
        
        tr.failed-row {
            background-color: #fff1f2 !important;
        }

        /* Alertas de materias reprobadas */
        .reprobadas-box {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #fecaca;
            background-color: #fef2f2;
            border-radius: 8px;
        }

        .reprobadas-box h3 {
            margin-top: 0;
            font-size: 14px;
            color: #991b1b;
        }

        /* Resumen Final */
        .footer-summary {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .promedio-final {
            background-color: #1a3a5a;
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            text-align: right;
        }

        .promedio-final span {
            display: block;
            font-size: 12px;
            text-transform: uppercase;
            opacity: 0.8;
        }

        .promedio-final strong {
            font-size: 24px;
        }

        /* Estilos de impresión */
        @media print {
            body { padding: 0; margin: 20px; }
            .container { max-width: 100%; }
            .no-print { display: none; }
            tr { page-break-inside: avoid; }
            .promedio-final {
                border: 1px solid #1a3a5a;
                color: #000;
                background-color: #f0f0f0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            th {
                background-color: #1a3a5a !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div class="logo">
            <img src="/img/logoBicentenario.jpg" alt="" style="max-width: 150%; max-height: 100%;">
        </div>
        <div class="header-text">
            <h1 class="title">Escuela Secundaria Bicentenario de la Independencia de México Num. 1049</h1>
            <div class="subtitle">GCO - Gestion de Calificaciones Online • Ciclo 2024-2025</div>
        </div>
    </div>

    <div class="student-info">
        <h2>Datos del Estudiante</h2>
        <div class="info-item">
            <div class="info-label">Nombre Completo</div>
            <strong>{{ $alumno->user->nombre }} {{ $alumno->user->apellido }}</strong>
        </div>
        <div class="info-item">
            <div class="info-label">Materia</div>
            <strong>{{ $materia->nombre }}</strong>
        </div>
        <div class="info-item">
            <div class="info-label">Grupo</div>
            <strong>{{ $grupo->nombre }}</strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30%;">Asignatura</th>
                <th class="text-center">T1</th>
                <th class="text-center">T2</th>
                <th class="text-center">T3</th>
                <th class="text-center">Promedio</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $materia->nombre }}</td>
                <td class="text-center">{{ $califs[1] ?? '-' }}</td>
                <td class="text-center">{{ $califs[2] ?? '-' }}</td>
                <td class="text-center">{{ $califs[3] ?? '-' }}</td>
                <td class="text-center"><strong>{{ $promedio ? number_format($promedio, 2) : 'N/A' }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 2rem;">
        @if(session('success'))
            <div style="color: green; margin-bottom: 1rem;">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('profesor.calificaciones', ['materia' => $materia->id, 'grupo' => $grupo->id, 'alumno' => $alumno->id]) }}">
            @csrf
            <h4>Actualizar calificaciones</h4>
            @for ($i = 1; $i <= 3; $i++)
                <div style="margin-bottom: 1rem;">
                    <label for="trimestre_{{ $i }}">{{ $i }}
                        @if ($i == 2)
                        do trimestre
                        @endif
                        @if ($i == 1 || $i == 3)
                        er trimestre
                        @endif
                    </label>
                    <input type="number" step="0.01" min="0" max="10" name="trimestre_{{ $i }}" id="trimestre_{{ $i }}" value="{{ $califs[$i] ?? '' }}" style="padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; width: 100px;">
                </div>
            @endfor
            <button type="submit" style="padding: 0.5rem 1rem; background-color: #1a3a5a; color: white; border: none; border-radius: 4px; cursor: pointer;">Guardar</button>
        </form>
    </div>
</div>  


</body>
</html>