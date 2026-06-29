<x-email-layout title="Recuperação de senha" accent="#0d6efd">

    <p style="font-size:22px;font-weight:bold;color:#011835;margin:0 0 20px;">
        Pedido de recuperação de senha
    </p>

    <p>Olá, <strong>{{ $autor->nome }}</strong>,</p>

    <p>
        Recebemos um pedido para redefinir a senha da sua conta na
        <strong>Vanguarda Académica</strong>. Se foi você quem solicitou,
        clique no botão abaixo para criar uma nova senha.
    </p>

    <div style="text-align:center;margin:32px 0;">
        <a href="{{ $url }}"
           style="display:inline-block;padding:14px 36px;background-color:#011835;color:#ffbb70;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;letter-spacing:0.3px;">
            Redefinir senha
        </a>
    </div>

    <div style="background:#e8f0fe;border-left:4px solid #0d6efd;padding:14px 18px;border-radius:0 6px 6px 0;margin:24px 0;">
        <p style="margin:0;font-size:13px;color:#1a3a6b;">
            <strong>Este link expira em {{ $expiry }} minutos.</strong>
            Após esse período terá de solicitar um novo link.
        </p>
    </div>

    <p style="font-size:13px;color:#6c757d;">
        Se não reconhece este pedido, ignore este e-mail — a sua senha permanece inalterada
        e nenhuma acção é necessária da sua parte.
    </p>

    <p style="font-size:13px;color:#6c757d;word-break:break-all;">
        Se o botão não funcionar, copie e cole este link no seu browser:<br>
        <a href="{{ $url }}" style="color:#0d6efd;">{{ $url }}</a>
    </p>

    <p>Atenciosamente,<br>
    <strong>Equipa Editorial — Vanguarda Académica</strong></p>

</x-email-layout>
