<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $notification_title }}</title>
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
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }
        .header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .header .subtitle {
            font-size: 16px;
            opacity: 0.95;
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
        .message-box {
            background: #f7fafc;
            border-left: 4px solid #4facfe;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
        }
        .message-box .message-content {
            color: #2d3748;
            font-size: 15px;
            line-height: 1.8;
            white-space: pre-wrap;
        }
        .gym-info {
            background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
            padding: 20px;
            border-radius: 12px;
            margin: 25px 0;
            text-align: center;
        }
        .gym-info .gym-label {
            font-size: 12px;
            color: #4338ca;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .gym-info .gym-name {
            font-size: 18px;
            color: #3730a3;
            font-weight: 700;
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
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <h1>📢 {{ $notification_title }}</h1>
            <div class="subtitle">Notificación Importante</div>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Hola {{ $user_name }},
            </div>

            <!-- Message Box -->
            <div class="message-box">
                <div class="message-content">{{ $notification_message }}</div>
            </div>

            <!-- Gym Info -->
            <div class="gym-info">
                <div class="gym-label">Gimnasio</div>
                <div class="gym-name">{{ $gym_name }}</div>
            </div>

            <!-- Footer Message -->
            <div class="footer-message">
                ¡Gracias por ser parte de nuestra comunidad! 💪
            </div>

            <p style="text-align: center; color: #718096; font-size: 14px; margin-top: 20px;">
                Si tienes alguna duda, no dudes en contactarnos.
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
