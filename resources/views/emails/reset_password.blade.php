<x-email-layout title="Redefinição de palavra-passe" accent="#011835">

    <p style="font-size:22px;font-weight:bold;color:#011835;margin:0 0 20px;">
        Redefinição de palavra-passe
    </p>

    <p>Olá, <strong>{{ $user->name }}</strong>,</p>

    <p>
        Recebemos um pedido para redefinir a palavra-passe associada a esta conta.
        Clique no botão abaixo para criar uma nova palavra-passe:
    </p>

    <div style="text-align:center;margin:32px 0;">
        <a href="{{ $url }}"
           style="display:inline-block;padding:14px 36px;background-color:#011835;color:#ffbb70;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;letter-spacing:0.3px;">
            Redefinir palavra-passe
        </a>
    </div>

    <p style="font-size:13px;color:#555;">
        Este link é válido durante <strong>{{ $expiresIn }} minutos</strong>.
        Após esse período, deverá solicitar um novo link.
    </p>

    <div style="background:#fff8e1;border-left:4px solid #ffbb70;border-radius:4px;padding:14px 18px;margin:24px 0;">
        <p style="margin:0;font-size:13px;color:#6d5c00;">
            <strong>Não pediu a redefinição?</strong> Ignore este e-mail — a sua conta permanece segura
            e a palavra-passe não será alterada.
        </p>
    </div>

    <p style="font-size:12px;color:#888;margin:24px 0 0;">
        Se o botão acima não funcionar, copie e cole o seguinte endereço no seu navegador:
    </p>
    <p style="font-size:12px;color:#011835;word-break:break-all;margin:6px 0 0;">
        {{ $url }}
    </p>

    <p style="margin-top:32px;">Atenciosamente,<br>
    <strong>Equipa Editorial — Vanguarda Académica</strong></p>

</x-email-layout>
