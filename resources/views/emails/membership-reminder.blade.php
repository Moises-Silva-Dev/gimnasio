<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recordatorio de Membresía</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 20px;
            line-height: 1.6;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        .header {
            background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%);
            padding: 40px 30px;
            text-align: center;
            color: #2d3436;
        }
        .header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        .header .subtitle {
            font-size: 16px;
            opacity: 0.85;
            font-weight: 500;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 20px;
            color: #2d3748;
            margin-bottom: 25px;
            font-weight: 600;
        }
        .info-grid {
            display: table;
            width: 100%;
            margin: 30px 0;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .info-row {
            display: table-row;
        }
        .info-row:nth-child(even) {
            background: #f7fafc;
        }
        .info-label, .info-value {
            display: table-cell;
            padding: 18px 20px;
            border-bottom: 1px solid #e2e8f0;
        }
        .info-row:last-child .info-label,
        .info-row:last-child .info-value {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #4a5568;
            width: 40%;
            font-size: 14px;
        }
        .info-value {
            color: #2d3748;
            font-weight: 500;
            font-size: 15px;
        }
        .alert-box {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border-left: 4px solid #f59e0b;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
        }
        .alert-box .alert-icon {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .alert-box .alert-title {
            font-size: 18px;
            font-weight: 700;
            color: #92400e;
            margin-bottom: 8px;
        }
        .alert-box .alert-text {
            color: #78350f;
            font-size: 14px;
            line-height: 1.6;
        }
        .action-section {
            background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
            padding: 25px;
            border-radius: 12px;
            margin: 25px 0;
            text-align: center;
        }
        .action-section h3 {
            color: #3730a3;
            font-size: 18px;
            margin-bottom: 12px;
            font-weight: 700;
        }
        .action-section p {
            color: #4338ca;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .action-button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 36px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 15px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .tips-section {
            background: #f0fdf4;
            border-radius: 12px;
            padding: 20px;
            margin: 25px 0;
            border: 1px solid #bbf7d0;
        }
        .tips-section h3 {
            color: #166534;
            font-size: 16px;
            margin-bottom: 12px;
            font-weight: 700;
        }
        .tips-section ul {
            list-style: none;
            padding: 0;
        }
        .tips-section li {
            color: #15803d;
            font-size: 14px;
            padding: 8px 0;
            padding-left: 24px;
            position: relative;
        }
        .tips-section li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #16a34a;
            font-weight: bold;
        }
        .footer-message {
            text-align: center;
            color: #4a5568;
            font-size: 16px;
            margin: 30px 0 20px 0;
        }
        .footer {
            background: #f7fafc;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
        }
        .footer p {
            color: #718096;
            font-size: 13px;
            margin: 5px 0;
        }
        .footer .brand {
            font-weight: 700;
            color: #2d3748;
            margin-top: 15px;
        }
        @media only screen and (max-width: 600px) {
            body {
                padding: 20px 10px;
            }
            .header h1 {
                font-size: 24px;
            }
            .content {
                padding: 30px 20px;
            }
            .info-label, .info-value {
                display: block;
                width: 100%;
                padding: 12px 15px;
            }
            .info-label {
                background: #edf2f7;
                border-bottom: none;
                padding-bottom: 8px;
            }
            .info-value {
                padding-top: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <h1>⚠️ Recordatorio de Membresía</h1>
            <div class="subtitle">Tu membresía vence pronto</div>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Hola {{ $name }},
            </div>

            <!-- Info Grid -->
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">📋 Membresía</div>
                    <div class="info-value">{{ $membership_name }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">🏋️ Gimnasio</div>
                    <div class="info-value">{{ $gym_name }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">📅 Fecha de Vencimiento</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($end_date)->format('d/m/Y') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">⏱️ Estado</div>
                    <div class="info-value">{{ $status }}</div>
                </div>
            </div>

            <!-- Alert Box -->
            <div class="alert-box">
                <div class="alert-icon">⏰</div>
                <div class="alert-title">Tu membresía vence en 7 días ({{ \Carbon\Carbon::parse($end_date)->format('d/m/Y') }})</div>
                <div class="alert-text">
                    Te recordamos que tu membresía está próxima a vencer. 
                    <br><br>
                    Para evitar interrupciones en tu acceso al gimnasio, te recomendamos renovarla con anticipación.
                </div>
            </div>

            <!-- Tips Section -->
            <div class="tips-section">
                <h3>💡 Beneficios de renovar anticipadamente</h3>
                <ul>
                    <li>Mantén tu acceso sin interrupciones</li>
                    <li>Conserva tu rutina de entrenamiento</li>
                    <li>Evita trámites de última hora</li>
                </ul>
            </div>

            <!-- Action Section -->
            <div class="action-section">
                <h3>📞 Renueva tu Membresía</h3>
                <p>Comunícate con el administrador del {{ $gym_name }} para renovar</p>
                <a href="{{ config('app.url') }}" class="action-button">Ir al Portal del Gimnasio</a>
            </div>

            <!-- Footer Message -->
            <div class="footer-message">
                ¡Gracias por ser parte de nuestra comunidad de fitness! 💪
            </div>

            <p style="text-align: center; color: #718096; font-size: 14px; margin-top: 20px;">
                Cualquier duda, no dudes en contactar con nuestro equipo.
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Este es un correo automático. Por favor, no respondas a este mensaje.</p>
            <p class="brand">Laravel © {{ date('Y') }} - Todos los derechos reservados</p>
        </div>
    </div>
</body>
</html>
