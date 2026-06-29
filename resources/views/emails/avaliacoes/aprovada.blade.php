<x-email-layout title="Avaliação Concluída" accent="#198754">

    <p style="font-size:22px;font-weight:bold;color:#011835;margin:0 0 20px;">
        Avaliação concluída — artigo aprovado
    </p>

    <p>Olá, <strong>{{ $artigo->editor->name ?? 'Editor' }}</strong>,</p>

    <p>
        Informamos que a avaliação do seguinte artigo foi concluída com resultado
        <strong style="color:#198754;">aprovado</strong> e está pronto para a fase de edição.
    </p>

    <div style="background:#f8f9fa;border:1px solid #dee2e6;border-radius:6px;padding:18px 22px;margin:24px 0;">
        <p style="margin:0 0 6px;font-size:13px;color:#6c757d;text-transform:uppercase;letter-spacing:.8px;">Artigo avaliado</p>
        <p style="margin:0;font-size:16px;font-weight:bold;color:#011835;">{{ $artigo->titulo }}</p>
        <p style="margin:6px 0 0;font-size:13px;color:#6c757d;">
            Autor: {{ $artigo->autor_nome }}
        </p>

        <div style="margin-top:14px;padding-top:14px;border-top:1px solid #dee2e6;">
            <table cellpadding="0" cellspacing="0" border="0" width="100%">
                <tr>
                    <td style="padding:3px 0;font-size:13px;color:#6c757d;width:160px;">Nota final</td>
                    <td style="padding:3px 0;font-size:13px;color:#198754;font-weight:bold;">{{ $avaliacao->nota_final }} / 15</td>
                </tr>
                <tr>
                    <td style="padding:3px 0;font-size:13px;color:#6c757d;">Originalidade</td>
                    <td style="padding:3px 0;font-size:13px;color:#333;">{{ $avaliacao->criterio_originalidade }} / 5</td>
                </tr>
                <tr>
                    <td style="padding:3px 0;font-size:13px;color:#6c757d;">Relevância</td>
                    <td style="padding:3px 0;font-size:13px;color:#333;">{{ $avaliacao->criterio_relevancia }} / 5</td>
                </tr>
                <tr>
                    <td style="padding:3px 0;font-size:13px;color:#6c757d;">Clareza</td>
                    <td style="padding:3px 0;font-size:13px;color:#333;">{{ $avaliacao->criterio_clareza }} / 5</td>
                </tr>
            </table>
        </div>
    </div>

    <p>
        Por favor aceda à plataforma para prosseguir com o processo de edição do artigo.
    </p>

    <div style="text-align:center;margin:32px 0;">
        <a href="{{ route('artigos.show', $artigo->id) }}"
           style="display:inline-block;padding:14px 32px;background-color:#011835;color:#ffbb70;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;letter-spacing:0.3px;">
            Ver artigo no painel
        </a>
    </div>

    <p>Atenciosamente,<br>
    <strong>Equipa Editorial — Vanguarda Académica</strong></p>

</x-email-layout>
