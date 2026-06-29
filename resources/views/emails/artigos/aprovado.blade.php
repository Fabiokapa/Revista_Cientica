<x-email-layout title="Artigo Aceite" accent="#198754">

    <p style="font-size:22px;font-weight:bold;color:#011835;margin:0 0 20px;">
        O seu artigo foi aceite!
    </p>

    <p>Olá, <strong>{{ $nomeAutor }}</strong>,</p>

    <p>
        É com grande satisfação que informamos que o seu artigo foi <strong style="color:#198754;">aceite</strong>
        para publicação na <strong>Vanguarda Académica</strong>.
    </p>

    <div style="background:#f8f9fa;border:1px solid #dee2e6;border-radius:6px;padding:18px 22px;margin:24px 0;">
        <p style="margin:0 0 6px;font-size:13px;color:#6c757d;text-transform:uppercase;letter-spacing:.8px;">Artigo</p>
        <p style="margin:0;font-size:16px;font-weight:bold;color:#011835;">{{ $tituloArtigo }}</p>
        @if($artigo->data_publicacao)
            <p style="margin:8px 0 0;font-size:13px;color:#6c757d;">
                Data de publicação: {{ $artigo->data_publicacao->format('d/m/Y') }}
            </p>
        @endif
        @if($artigo->parecer_editor)
            <p style="margin:10px 0 0;font-size:14px;color:#555;font-style:italic;">
                "{{ $artigo->parecer_editor }}"
            </p>
        @endif
    </div>

    <p>
        Parabéns pelo trabalho desenvolvido. A sua contribuição é fundamental para
        o desenvolvimento do conhecimento científico na nossa comunidade académica.
    </p>

    <div style="text-align:center;margin:32px 0;">
        <a href="{{ route('site.index') }}"
           style="display:inline-block;padding:14px 32px;background-color:#011835;color:#ffbb70;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;letter-spacing:0.3px;">
            Visitar a Revista
        </a>
    </div>

    <p>Atenciosamente,<br>
    <strong>Equipa Editorial — Vanguarda Académica</strong></p>

</x-email-layout>
