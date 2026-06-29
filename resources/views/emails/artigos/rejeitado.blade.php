<x-email-layout title="Decisão sobre o seu Artigo" accent="#dc3545">

    <p style="font-size:22px;font-weight:bold;color:#011835;margin:0 0 20px;">
        Decisão editorial sobre o seu artigo
    </p>

    <p>Olá, <strong>{{ $nomeAutor }}</strong>,</p>

    <p>
        Após cuidadosa análise pela nossa equipa editorial, informamos que o seu artigo
        <strong style="color:#dc3545;">não foi aprovado</strong> para publicação nesta edição da
        <strong>Vanguarda Académica</strong>.
    </p>

    <div style="background:#f8f9fa;border:1px solid #dee2e6;border-radius:6px;padding:18px 22px;margin:24px 0;">
        <p style="margin:0 0 6px;font-size:13px;color:#6c757d;text-transform:uppercase;letter-spacing:.8px;">Artigo avaliado</p>
        <p style="margin:0;font-size:16px;font-weight:bold;color:#011835;">{{ $tituloArtigo }}</p>
        @if($artigo->parecer_editor)
            <p style="margin:12px 0 0;font-size:13px;color:#6c757d;text-transform:uppercase;letter-spacing:.8px;">Parecer editorial</p>
            <p style="margin:6px 0 0;font-size:14px;color:#555;line-height:1.6;">{{ $artigo->parecer_editor }}</p>
        @endif
    </div>

    <p>
        Agradecemos o seu interesse e empenho na submissão do trabalho. Encorajamos-o(a)
        a considerar as observações editoriais e a submeter novos artigos em futuras edições.
    </p>

    <p>
        A <strong>Vanguarda Académica</strong> continua sempre aberta a receber novas contribuições científicas.
    </p>

    <div style="text-align:center;margin:32px 0;">
        <a href="{{ route('site.normas_autores') }}"
           style="display:inline-block;padding:14px 32px;background-color:#011835;color:#ffbb70;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;letter-spacing:0.3px;">
            Consultar normas para autores
        </a>
    </div>

    <p>Atenciosamente,<br>
    <strong>Equipa Editorial — Vanguarda Académica</strong></p>

</x-email-layout>
