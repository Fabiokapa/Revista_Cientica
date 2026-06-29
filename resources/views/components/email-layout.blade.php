<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('app.name') }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f0f2f5;font-family:Arial,Helvetica,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f0f2f5" style="padding:32px 16px;">
    <tr><td align="center">
        <table width="600" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff"
               style="border-radius:8px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.10);max-width:600px;">

            {{-- Header --}}
            <tr>
                <td align="center" bgcolor="#011835" style="padding:28px 40px;">
                    <p style="margin:0;font-size:24px;font-weight:bold;color:#ffbb70;letter-spacing:0.5px;">
                        Vanguarda Académica
                    </p>
                    <p style="margin:6px 0 0;font-size:11px;color:#7fa3c8;letter-spacing:1.5px;text-transform:uppercase;">
                        Revista Científica Multidisciplinar
                    </p>
                </td>
            </tr>

            {{-- Accent bar --}}
            <tr>
                <td bgcolor="{{ $accent ?? '#ffbb70' }}" height="4" style="font-size:0;line-height:0;">&nbsp;</td>
            </tr>

            {{-- Body --}}
            <tr>
                <td style="padding:36px 40px 28px;color:#333333;font-size:15px;line-height:1.7;">
                    {{ $slot }}
                </td>
            </tr>

            {{-- Footer --}}
            <tr>
                <td bgcolor="#f8f9fa" style="padding:20px 40px;border-top:1px solid #e9ecef;text-align:center;">
                    <p style="margin:0;font-size:12px;color:#6c757d;line-height:1.6;">
                        Este é um e-mail automático — por favor não responda a esta mensagem.
                    </p>
                    <p style="margin:6px 0 0;font-size:12px;color:#adb5bd;">
                        © {{ date('Y') }} {{ config('app.name') }}. Todos os direitos reservados.
                    </p>
                </td>
            </tr>

        </table>
    </td></tr>
</table>
</body>
</html>
