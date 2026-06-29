<x-email-layout title="Conta Desactivada" accent="#dc3545">

    <p style="font-size:22px;font-weight:bold;color:#011835;margin:0 0 20px;">
        A sua conta foi desactivada
    </p>

    <p>Olá, <strong>{{ $usuario->nome }}</strong>,</p>

    <p>
        Informamos que a sua conta na <strong>Vanguarda Académica</strong>
        foi <strong style="color:#dc3545;">desactivada</strong> pela equipa de administração.
    </p>

    <div style="background:#f8d7da;border-left:4px solid #dc3545;padding:14px 18px;border-radius:0 6px 6px 0;margin:24px 0;">
        <p style="margin:0;font-size:14px;color:#58151c;">
            <strong>O que isso significa:</strong> O acesso à plataforma ficará bloqueado
            enquanto a sua conta estiver desactivada. Não será possível submeter artigos
            nem aceder às suas submissões anteriores.
        </p>
    </div>

    <p>
        Se acredita que esta acção foi um engano, ou se deseja mais informações,
        entre em contacto com a equipa editorial através dos nossos canais oficiais.
    </p>

    <div style="text-align:center;margin:32px 0;">
        <a href="{{ route('site.contacto') }}"
           style="display:inline-block;padding:14px 32px;background-color:#011835;color:#ffbb70;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;letter-spacing:0.3px;">
            Contactar a equipa editorial
        </a>
    </div>

    <p>Atenciosamente,<br>
    <strong>Equipa Editorial — Vanguarda Académica</strong></p>

</x-email-layout>
