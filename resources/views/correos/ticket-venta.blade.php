<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ticket de compra</title>
</head>
<body style="margin:0;background:#eef0f3;font-family:Segoe UI, Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center" style="padding:40px 16px;">
                <table width="460" cellpadding="0" cellspacing="0" style="background:#ffffff;border:1px solid #dde1e7;">
                    <tr>
                        <td style="background:#0a0c10;padding:22px 28px;border-bottom:3px solid #1559ff;text-align:center;">
                            <span style="color:#fff;font-weight:700;letter-spacing:.05em;text-transform:uppercase;font-size:15px;">POS Extra</span>
                            <div style="color:#9aa0ad;font-size:12px;margin-top:4px;">Comprobante de venta {{ $venta->folio }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 28px;">
                            <p style="margin:0 0 4px;font-size:13.5px;color:#5b6170;">Fecha: {{ $venta->created_at->format('d/m/Y H:i') }}</p>
                            <p style="margin:0 0 16px;font-size:13.5px;color:#5b6170;">Método de pago: {{ $venta->metodo_pago }}</p>

                            <table width="100%" cellpadding="6" cellspacing="0" style="border-top:1px dashed #dde1e7;border-bottom:1px dashed #dde1e7;margin-bottom:14px;">
                                @foreach ($venta->detalles as $detalle)
                                    <tr>
                                        <td style="font-size:13.5px;color:#0f1115;">{{ $detalle->cantidad }} × {{ $detalle->nombre_producto }}</td>
                                        <td align="right" style="font-size:13.5px;color:#0f1115;">${{ number_format($detalle->subtotal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </table>

                            <table width="100%" cellpadding="3" cellspacing="0">
                                <tr><td style="font-size:13px;color:#5b6170;">Subtotal</td><td align="right" style="font-size:13px;color:#5b6170;">${{ number_format($venta->subtotal, 2) }}</td></tr>
                                <tr><td style="font-size:13px;color:#5b6170;">IVA (16%)</td><td align="right" style="font-size:13px;color:#5b6170;">${{ number_format($venta->impuesto, 2) }}</td></tr>
                                <tr><td style="font-size:18px;font-weight:800;color:#0f1115;padding-top:6px;">Total</td><td align="right" style="font-size:18px;font-weight:800;color:#1559ff;padding-top:6px;">${{ number_format($venta->total, 2) }}</td></tr>
                            </table>

                            <p style="margin:22px 0 0;font-size:12px;color:#939aa8;">Gracias por tu compra.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
