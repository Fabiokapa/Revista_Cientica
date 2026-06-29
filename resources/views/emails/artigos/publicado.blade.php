<x-email-layout title="Artigo Publicado" accent="#0d6efd">

    <p style="font-size:22px;font-weight:bold;color:#011835;margin:0 0 20px;">
        O seu artigo foi publicado!
    </p>

    <p>Olá, <strong>{{ $nomeAutor }}</strong>,</p>

    <p>
        É com muito orgulho que comunicamos que o seu artigo está agora
        <strong style="color:#0d6efd;">publicado</strong> na <strong>Vanguarda Académica</strong>
        e acessível ao público científico.
    </p>

    <div style="background:#f8f9fa;border:1px solid #dee2e6;border-radius:6px;padding:18px 22px;margin:24px 0;">
        <p style="margin:0 0 6px;font-size:13px;color:#6c757d;text-transform:uppercase;letter-spacing:.8px;">Artigo publicado</p>
        <p style="margin:0;font-size:16px;font-weight:bold;color:#011835;">{{ $tituloArtigo }}</p>
        @if($artigo->edicao)
            <p style="margin:10px 0 0;font-size:14px;color:#555;">
                <strong>Edição:</strong>
                Volume {{ $artigo->edicao->volume_numero ?? $artigo->edicao->volume }},
                N.º {{ $artigo->edicao->numero }}
                ({{ $artigo->edicao->ano }})
            </p>
        @endif
        @if($artigo->data_publicacao)
            <p style="margin:6px 0 0;font-size:13px;color:#6c757d;">
                Data de publicação: {{ $artigo->data_publicacao->format('d \d\e F \d\e Y') }}
            </p>
        @endif
    </div>

    <p>
        Parabéns pela sua contribuição! O seu trabalho já está disponível para
        consulta e download por toda a comunidade científica.
    </p>

    <div style="text-align:center;margin:32px 0;">
        <a href="{{ route('site.artigo', $artigo->id) }}"
           style="display:inline-block;padding:14px 32px;background-color:#011835;color:#ffbb70;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;letter-spacing:0.3px;">
            Ver artigo publicado
        </a>
    </div>

    <p>Atenciosamente,<br>
    <strong>Equipa Editorial — Vanguarda Académica</strong></p>

</x-email-layout>
