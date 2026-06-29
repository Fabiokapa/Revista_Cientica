<x-email-layout title="Conta Activada" accent="#198754">

    <p style="font-size:22px;font-weight:bold;color:#011835;margin:0 0 20px;">
        Conta activada com sucesso!
    </p>

    <p>Olá, <strong>{{ $usuario->nome }}</strong>,</p>

    <p>
        Temos o prazer de informar que a sua conta na <strong>Vanguarda Académica</strong>
        foi <strong style="color:#198754;">activada</strong> com sucesso pela equipa de administração.
    </p>

    <p>
        A partir de agora já pode aceder à plataforma, submeter artigos científicos e
        acompanhar o estado de todas as suas submissões em tempo real.
    </p>

    <div style="background:#d1e7dd;border-left:4px solid #198754;padding:14px 18px;border-radius:0 6px 6px 0;margin:24px 0;">
        <p style="margin:0;font-size:14px;color:#0a3622;">
            <strong>A sua conta:</strong> {{ $usuario->email }}
        </p>
    </div>

    <div style="text-align:center;margin:32px 0;">
        <a href="{{ route('site.entrar') }}"
           style="display:inline-block;padding:14px 32px;background-color:#011835;color:#ffbb70;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;letter-spacing:0.3px;">
            Aceder à plataforma
        </a>
    </div>

    <p style="font-size:13px;color:#6c757d;">
        Se não reconhece esta acção ou tem dúvidas, por favor contacte-nos.
    </p>

    <p>Atenciosamente,<br>
    <strong>Equipa Editorial — Vanguarda Académica</strong></p>

</x-email-layout>
