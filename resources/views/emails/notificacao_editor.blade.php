<x-email-layout title="Artigo Atribuído para Edição" accent="#0d6efd">

    <p style="font-size:22px;font-weight:bold;color:#011835;margin:0 0 20px;">
        Novo artigo atribuído para edição
    </p>

    <p>Prezado(a) <strong>{{ $editor_nome }}</strong>,</p>

    <p>
        Foi-lhe atribuído como <strong>Editor(a) Responsável</strong> o seguinte artigo
        submetido à <strong>Vanguarda Académica</strong>.
        O artigo foi aprovado na fase de avaliação e aguarda o processo de edição.
    </p>

    <div style="background:#f8f9fa;border:1px solid #dee2e6;border-radius:6px;padding:18px 22px;margin:24px 0;">
        <p style="margin:0 0 10px;font-size:13px;color:#6c757d;text-transform:uppercase;letter-spacing:.8px;">Detalhes do artigo</p>
        <table cellpadding="0" cellspacing="0" border="0" width="100%">
            <tr>
                <td style="padding:4px 0;font-size:14px;color:#6c757d;width:120px;vertical-align:top;">Título</td>
                <td style="padding:4px 0;font-size:14px;color:#011835;font-weight:bold;">{{ $titulo }}</td>
            </tr>
            <tr>
                <td style="padding:4px 0;font-size:14px;color:#6c757d;">Autor</td>
                <td style="padding:4px 0;font-size:14px;color:#333;">{{ $autor->nome ?? $autor }}</td>
            </tr>
        </table>

        @if($resumo)
            <div style="margin-top:14px;padding-top:14px;border-top:1px solid #dee2e6;">
                <p style="margin:0 0 6px;font-size:13px;color:#6c757d;text-transform:uppercase;letter-spacing:.8px;">Resumo</p>
                <p style="margin:0;font-size:14px;color:#555;line-height:1.6;">
                    {{ \Illuminate\Support\Str::limit($resumo, 300) }}
                </p>
            </div>
        @endif
    </div>

    <p style="font-size:14px;color:#555;">
        Solicitamos que analise o artigo e inicie o processo editorial conforme
        os padrões e critérios da revista.
    </p>

    <div style="text-align:center;margin:32px 0;">
        <a href="{{ $link }}"
           style="display:inline-block;padding:14px 32px;background-color:#011835;color:#ffbb70;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;letter-spacing:0.3px;">
            Aceder ao artigo
        </a>
    </div>

    <p>Atenciosamente,<br>
    <strong>Equipa Editorial — Vanguarda Académica</strong></p>

</x-email-layout>
