<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificación SIFIE</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            line-height: 1.6;
            color: #333;
        }

        .email-container {
            width: 100%;
            margin: 0;
            background-color: #ffffff;
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .content {
            padding: 40px 30px;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .greeting {
            font-size: 18px;
            color: #1e3a8a;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .message {
            background-color: #f8fafc;
            border-left: 4px solid #3b82f6;
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 6px 6px 0;
            font-size: 16px;
            line-height: 1.7;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .cta-section {
            text-align: center;
            margin: 35px 0;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white !important;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 25px;
            display: inline-block;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(30, 58, 138, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30, 58, 138, 0.4);
        }

        .footer {
            background-color: #1f2937;
            color: #d1d5db;
            padding: 25px 30px;
            text-align: center;
        }

        .footer-logo {
            margin-bottom: 15px;
        }

        .footer p {
            font-size: 14px;
            margin-bottom: 10px;
        }

        .divider {
            height: 2px;
            background: linear-gradient(90deg, #1e3a8a 0%, #3b82f6 100%);
            margin: 20px 0;
        }

        @media (max-width: 600px) {
            .header, .content, .footer {
                padding: 20px;
            }

            .header h1 {
                font-size: 18px;
            }

            .btn-primary {
                padding: 12px 25px;
                font-size: 14px;
            }

            .content {
                padding: 15px;
            }

            .message {
                font-size: 14px;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header con logo FIE -->
        <div class="header">
            <div style="display: flex; align-items: center; justify-content: flex-start; text-align: left;">
                <div style="text-align: left;">
                    <h1 style="margin-bottom: 5px; color: white; font-weight: 600; font-size: 20px;">FACULTAD DE INGENIERIA DEL EJERCITO</h1>
                    <p style="margin-bottom: 0; color: rgba(255,255,255,0.9); font-size: 14px;">Sistema Integrado de la FIE</p>
                </div>
            </div>
        </div>

        <!-- Contenido principal -->
        <div class="content">
            <div class="greeting">
                Hola {{ $datos['apellido'] }}, {{ $datos['nombre'] }}
            </div>

            <div class="message">
                {{ $mensaje }}
            </div>

            <div class="divider"></div>

            <div class="cta-section">
                <a href="{{ url('/solicitudTarjeta') }}" class="btn-primary">
                    Ver Solicitud de Tarjeta
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="footer-logo">
                <strong>SIFIE</strong>
            </div>
            <p>Este es un mensaje automático del sistema SIFIE.</p>
            <p>Por favor, no responder a este email.</p>
        </div>
    </div>
</body>
<!-- Texto único para evitar truncado de Gmail -->
<div class="gmail-fix" style="color: white !important;">
    {{ \Str::random(100) }}
    {{ date('Y-m-d H:i:s') }}
    {{ \Str::random(50) }}
</div>
</html>
