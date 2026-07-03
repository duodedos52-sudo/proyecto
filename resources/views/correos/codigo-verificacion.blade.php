<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Código de verificación</title>
</head>
<body style="margin:0;background:#eef0f3;font-family:Segoe UI, Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center" style="padding:40px 16px;">
                <table width="440" cellpadding="0" cellspacing="0" style="background:#ffffff;border:1px solid #dde1e7;">
                    <tr>
                        <td style="background:#0a0c10;padding:22px 28px;border-bottom:3px solid #1559ff;">
                            <span style="color:#fff;font-weight:700;letter-spacing:.05em;text-transform:uppercase;font-size:15px;">POS Extra</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px 28px;">
                            <p style="margin:0 0 14px;font-size:15px;color:#0f1115;">Hola <b>{{ $usuario->nombre }}</b>,</p>
                            <p style="margin:0 0 22px;font-size:14px;color:#5b6170;">
                                Usa este código para verificar tu correo y activar tu cuenta. Es válido por 15 minutos.
                            </p>
                            <div style="text-align:center;margin:0 0 24px;">
                                <span style="display:inline-block;background:#eef0f3;border:1px solid #dde1e7;padding:16px 30px;font-size:32px;font-weight:800;letter-spacing:.18em;font-family:Consolas,monospace;color:#1559ff;">
                                    {{ $codigo }}
                                </span>
                            </div>
                            <p style="margin:0;font-size:12.5px;color:#939aa8;">
                                Si no solicitaste este código, puedes ignorar este correo.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
