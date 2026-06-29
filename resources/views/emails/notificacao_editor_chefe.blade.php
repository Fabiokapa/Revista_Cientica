<x-email-layout title="Nova Submissão Recebida" accent="#ffbb70">

    <p style="font-size:22px;font-weight:bold;color:#011835;margin:0 0 20px;">
        Nova submissão recebida
    </p>

    <p>Olá, <strong>Editor-chefe</strong>,</p>

    <p>
        Um novo artigo foi submetido à <strong>Vanguarda Académica</strong> e
        aguarda análise e atribuição de revisores.
    </p>

    <div style="background:#f8f9fa;border:1px solid #dee2e6;border-radius:6px;padding:18px 22px;margin:24px 0;">
        <p style="margin:0 0 10px;font-size:13px;color:#6c757d;text-transform:uppercase;letter-spacing:.8px;">Detalhes da submissão</p>
        <table cellpadding="0" cellspacing="0" border="0" width="100%">
            <tr>
                <td style="padding:4px 0;font-size:14px;color:#6c757d;width:120px;vertical-align:top;">Título</td>
                <td style="padding:4px 0;font-size:14px;color:#011835;font-weight:bold;">{{ $titulo }}</td>
            </tr>
            <tr>
                <td style="padding:4px 0;font-size:14px;color:#6c757d;">Autor</td>
                <td style="padding:4px 0;font-size:14px;color:#333;">{{ $autor }}</td>
            </tr>
            @if(isset($artigo->area) && $artigo->area)
                <tr>
                    <td style="padding:4px 0;font-size:14px;color:#6c757d;">Área</td>
                    <td style="padding:4px 0;font-size:14px;color:#333;">{{ $artigo->area }}</td>
                </tr>
            @endif
            <tr>
                <td style="padding:4px 0;font-size:14px;color:#6c757d;">Data</td>
                <td style="padding:4px 0;font-size:14px;color:#333;">{{ $artigo->created_at->format('d/m/Y \à\s H:i') }}</td>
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

    <div style="text-align:center;margin:32px 0;">
        <a href="{{ $link }}"
           style="display:inline-block;padding:14px 32px;background-color:#011835;color:#ffbb70;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;letter-spacing:0.3px;">
            Ver submissão no painel
        </a>
    </div>

    <p>Atenciosamente,<br>
    <strong>Sistema Editorial — Vanguarda Académica</strong></p>

</x-email-layout>
